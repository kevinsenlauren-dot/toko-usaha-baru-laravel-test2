<?php

namespace App\Http\Controllers;

use App\Models\SesiLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StokService;
use App\Services\JurnalService;

// Mencatat barang masuk dari distributor (FR-07 / UC-07)
class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $awal  = $bulan . '-01';
        $akhir = date('Y-m-t', strtotime($awal));

        $daftar = DB::table('barang_masuk as bm')
            ->leftJoin('distributor as d', 'bm.id_distributor', '=', 'd.id_distributor')
            ->leftJoin('detail_barang_masuk as dbm', 'bm.id_barang_masuk', '=', 'dbm.id_barang_masuk')
            ->whereBetween('bm.tanggal', [$awal, $akhir])
            ->groupBy('bm.id_barang_masuk', 'bm.tanggal', 'bm.no_referensi', 'bm.total_pembelian', 'd.nama_distributor')
            ->orderByDesc('bm.tanggal')->orderByDesc('bm.id_barang_masuk')
            ->select('bm.id_barang_masuk', 'bm.tanggal', 'bm.no_referensi', 'bm.total_pembelian', 'd.nama_distributor',
                     DB::raw('COUNT(dbm.id_detail_masuk) AS jenis'), DB::raw('COALESCE(SUM(dbm.jumlah),0) AS total_qty'))
            ->get();

        return view('barang_masuk.index', compact('daftar', 'bulan'));
    }

    public function create()
    {
        $distributor = DB::table('distributor')->where('status_aktif', 1)->orderBy('nama_distributor')->get();
        $barang = DB::table('barang')->where('status_aktif', 1)->orderBy('nama_barang')
            ->select('id_barang', 'kode_barang', 'nama_barang', 'satuan')->get();

        return view('barang_masuk.create', compact('distributor', 'barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_distributor'     => 'required|integer|exists:distributor,id_distributor',
            'tanggal'      => 'required|date',
            'no_referensi'       => 'nullable|string|max:50',
            'catatan'            => 'nullable|string|max:255',
            'item'               => 'required|array|min:1',
            'item.*.id_barang'   => 'required|integer|exists:barang,id_barang',
            'item.*.jumlah'      => 'required|integer|min:1|max:1000000',
            'item.*.harga_beli'  => 'required|numeric|min:1|max:999999999',
        ], [
            'item.required'              => 'Tambahkan minimal satu barang.',
            'item.*.id_barang.required'  => 'Pilih barang pada setiap baris.',
            'item.*.jumlah.required'     => 'Jumlah wajib diisi pada setiap baris.',
            'item.*.jumlah.min'          => 'Jumlah minimal 1.',
            'item.*.harga_beli.required' => 'Harga beli wajib diisi pada setiap baris.',
            'item.*.harga_beli.min'      => 'Harga beli minimal 1.',
        ]);

        $id = DB::transaction(function () use ($request) {
            $total = 0;
            foreach ($request->item as $it) {
                $total += ((int) $it['jumlah']) * ((float) $it['harga_beli']);
            }

            $idMasuk = DB::table('barang_masuk')->insertGetId([
                'id_distributor' => $request->id_distributor,
                'id_pengguna'    => SesiLogin::idPengguna(),
                'no_referensi'   => $request->no_referensi,
                'tanggal'  => $request->tanggal,
                'total_pembelian'    => $total,
                'catatan'        => $request->catatan,
                'dibuat_pada'    => now(),
            ]);

            foreach ($request->item as $it) {
                $qty   = (int) $it['jumlah'];
                $harga = (float) $it['harga_beli'];

                DB::table('detail_barang_masuk')->insert([
                    'id_barang_masuk' => $idMasuk,
                    'id_barang'       => (int) $it['id_barang'],
                    'jumlah'          => $qty,
                    'harga_beli'      => $harga,
                    'subtotal'        => $qty * $harga,
                ]);

                StokService::tambah((int) $it['id_barang'], $qty);
            }

            // Catat jurnal pembelian (Debit Beban Pembelian, Kredit Kas)
            JurnalService::postingPembelian((int) $idMasuk);

            return $idMasuk;
        });

        return redirect()->route('barang-masuk.show', $id)->with('success', 'Barang masuk berhasil dicatat dan stok bertambah.');
    }

    public function show($id)
    {
        $bm = DB::table('barang_masuk as bm')
            ->leftJoin('distributor as d', 'bm.id_distributor', '=', 'd.id_distributor')
            ->leftJoin('pengguna as p', 'bm.id_pengguna', '=', 'p.id_pengguna')
            ->where('bm.id_barang_masuk', (int) $id)
            ->select('bm.*', 'd.nama_distributor', 'p.nama_lengkap')
            ->first();
        abort_if(!$bm, 404);

        $detail = DB::table('detail_barang_masuk as dbm')
            ->join('barang as b', 'dbm.id_barang', '=', 'b.id_barang')
            ->where('dbm.id_barang_masuk', $bm->id_barang_masuk)
            ->select('dbm.*', 'b.nama_barang', 'b.kode_barang', 'b.satuan')
            ->get();

        return view('barang_masuk.show', compact('bm', 'detail'));
    }
}
