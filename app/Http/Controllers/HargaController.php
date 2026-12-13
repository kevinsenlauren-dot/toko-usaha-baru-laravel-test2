<?php

namespace App\Http\Controllers;

use App\Models\SesiLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Mengelola harga jual + riwayat perubahan (FR-05 / UC-05)
class HargaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $kategoriDipilih = trim((string) $request->query('kategori', ''));
        $kategoris = DB::table('barang')->whereNotNull('kategori')->where('kategori', '<>', '')
            ->distinct()->orderBy('kategori')->pluck('kategori');

        $q = DB::table('barang')->select('*');
        if ($cari !== '') {
            $kw = "%$cari%";
            $q->where(function ($w) use ($kw) {
                $w->where('nama_barang', 'like', $kw)->orWhere('kode_barang', 'like', $kw)->orWhere('kategori', 'like', $kw);
            });
        }
        if ($kategoriDipilih !== '') {
            $q->where('kategori', $kategoriDipilih);
        }

        // Harga 0 (belum diisi) ditampilkan paling atas agar cepat dilengkapi
        $barang = $q->orderByRaw('harga_jual > 0')->orderBy('nama_barang')->get();

        return view('harga.index', compact('barang', 'cari', 'kategoriDipilih', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $id = (int) $id;
        $barang = DB::table('barang')->where('id_barang', $id)->first();
        abort_if(!$barang, 404);

        $data = $request->validate([
            'harga_jual' => 'required|numeric|min:1|max:999999999',
        ]);

        $baru = (float) $data['harga_jual'];
        $lama = (float) $barang->harga_jual;

        if ($baru === $lama) {
            return back()->with('warning', 'Harga tidak berubah.');
        }

        DB::transaction(function () use ($id, $lama, $baru) {
            DB::table('barang')->where('id_barang', $id)->update(['harga_jual' => $baru]);
            DB::table('riwayat_harga')->insert([
                'id_barang'   => $id,
                'id_pengguna' => SesiLogin::idPengguna(),
                'harga_lama'  => $lama,
                'harga_baru'  => $baru,
                'tanggal_ubah' => now(),
            ]);
        });

        return back()->with('success', "Harga {$barang->nama_barang} diperbarui menjadi Rp " . number_format($baru, 0, ',', '.') . '. Berlaku untuk transaksi berikutnya.');
    }

    public function riwayat($id)
    {
        $barang = DB::table('barang')->where('id_barang', (int) $id)->first();
        abort_if(!$barang, 404);

        $riwayat = DB::table('riwayat_harga as r')
            ->leftJoin('pengguna as p', 'r.id_pengguna', '=', 'p.id_pengguna')
            ->where('r.id_barang', $barang->id_barang)
            ->orderByDesc('r.tanggal_ubah')->orderByDesc('r.id_riwayat')
            ->select('r.*', 'p.nama_lengkap')
            ->get();

        return view('harga.riwayat', compact('barang', 'riwayat'));
    }
}
