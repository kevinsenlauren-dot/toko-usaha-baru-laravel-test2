<?php

namespace App\Http\Controllers;

use App\Models\SesiLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StokService;

class StokController extends Controller
{
    // Pemantauan stok menipis (FR-09 / UC-09)
    public function menipis(Request $request)
    {
        $semua = $request->query('semua') === '1';

        $q = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->where('b.status_aktif', 1)
            ->select('b.*', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'));

        if (!$semua) {
            $q->whereRaw('COALESCE(ds.stok_akhir, 0) <= b.stok_minimum');
        }

        $barang = $q->orderByRaw('COALESCE(ds.stok_akhir, 0) - b.stok_minimum')->orderBy('b.nama_barang')->get();

        return view('stok.menipis', compact('barang', 'semua'));
    }

    // Daftar barang yang perlu dipesan + perbandingan harga beli terakhir tiap distributor (FR-10 / UC-10)
    public function pesan()
    {
        $barang = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->where('b.status_aktif', 1)
            ->whereRaw('COALESCE(ds.stok_akhir, 0) <= b.stok_minimum')
            ->select('b.*', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'))
            ->orderByRaw('COALESCE(ds.stok_akhir, 0) - b.stok_minimum')->orderBy('b.nama_barang')
            ->get();

        $ids = $barang->pluck('id_barang')->all();
        $perBarang = [];

        if (!empty($ids)) {
            // Urut terbaru dulu; per (barang, distributor) hanya ambil pembelian paling baru
            $riwayat = DB::table('detail_barang_masuk as dbm')
                ->join('barang_masuk as bm', 'dbm.id_barang_masuk', '=', 'bm.id_barang_masuk')
                ->leftJoin('distributor as d', 'bm.id_distributor', '=', 'd.id_distributor')
                ->whereIn('dbm.id_barang', $ids)
                ->orderByDesc('bm.tanggal')->orderByDesc('bm.id_barang_masuk')
                ->select('dbm.id_barang', 'd.id_distributor', 'd.nama_distributor', 'dbm.harga_beli', 'bm.tanggal')
                ->get();

            foreach ($riwayat as $r) {
                if (!isset($perBarang[$r->id_barang][$r->id_distributor])) {
                    $perBarang[$r->id_barang][$r->id_distributor] = $r;
                }
            }
        }

        $tawaran = [];
        foreach ($perBarang as $idBarang => $list) {
            $list = array_values($list);
            usort($list, fn ($a, $b) => $a->harga_beli <=> $b->harga_beli);
            $tawaran[$idBarang] = $list; // elemen pertama = termurah
        }

        return view('stok.pesan', compact('barang', 'tawaran'));
    }

    // Penyesuaian stok / opname (FR-08 / UC-08)
    public function penyesuaian()
    {
        $barang = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->orderBy('b.nama_barang')
            ->select('b.id_barang', 'b.kode_barang', 'b.nama_barang', 'b.satuan', 'b.status_aktif', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'))
            ->get();

        $log = DB::table('log_opname as ps')
            ->join('barang as b', 'ps.id_barang', '=', 'b.id_barang')
            ->leftJoin('pengguna as p', 'ps.id_pengguna', '=', 'p.id_pengguna')
            ->orderByDesc('ps.tanggal')->orderByDesc('ps.id_opname')
            ->limit(50)
            ->select('ps.*', 'b.nama_barang', 'b.satuan', 'p.nama_lengkap')
            ->get();

        return view('stok.penyesuaian', compact('barang', 'log'));
    }

    public function hapusPenyesuaian($id)
    {
        $id = (int) $id;
        $log = DB::table('log_opname')->where('id_opname', $id)->first();
        abort_if(!$log, 404);

        // Menghapus catatan audit saja; stok terkini tidak diubah/dibalikkan.
        DB::table('log_opname')->where('id_opname', $id)->delete();

        return redirect()->route('stok.penyesuaian')
            ->with('success', 'Riwayat penyesuaian berhasil dihapus dari database. Stok terkini tidak berubah.');
    }

    public function simpanPenyesuaian(Request $request)
    {
        $data = $request->validate([
            'id_barang'  => 'required|integer|exists:barang,id_barang',
            'stok_fisik' => 'required|integer|min:0|max:10000000',
            'alasan'     => 'required|string|max:255',
        ]);

        $hasil = DB::transaction(function () use ($data) {
            $stok    = StokService::kunci((int) $data['id_barang']);
            $sistem  = (int) $stok->stok_akhir;
            $fisik   = (int) $data['stok_fisik'];
            $selisih = $fisik - $sistem;

            if ($selisih !== 0) {
                StokService::koreksi((int) $data['id_barang'], $selisih);
            }

            DB::table('log_opname')->insert([
                'id_barang'   => $data['id_barang'],
                'id_pengguna' => SesiLogin::idPengguna(),
                'stok_sistem' => $sistem,
                'stok_fisik'  => $fisik,
                'selisih'     => $selisih,
                'alasan'      => $data['alasan'],
                'tanggal'     => now(),
            ]);

            return [$sistem, $fisik, $selisih];
        });

        [$sistem, $fisik, $selisih] = $hasil;
        $pesan = $selisih === 0
            ? 'Stok sistem sudah sama dengan stok fisik (' . $fisik . '). Pengecekan tetap dicatat.'
            : "Stok disesuaikan dari $sistem menjadi $fisik (selisih " . ($selisih > 0 ? '+' : '') . "$selisih).";

        return redirect()->route('stok.penyesuaian')->with('success', $pesan);
    }
}
