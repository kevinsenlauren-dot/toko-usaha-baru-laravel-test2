<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StokService;
use App\Services\JurnalService;
use App\Services\NotaService;
use App\Models\Keranjang;
use App\Models\SesiLogin;

class TransaksiController extends Controller
{
    // Halaman kasir: katalog + keranjang (FR-14, FR-16)
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        // Ambil kategori yang tersedia untuk pilihan filter.
        $kategoris = DB::table('barang')
            ->where('status_aktif', 1)
            ->whereNotNull('kategori')
            ->where('kategori', '<>', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $query = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->where('b.status_aktif', 1)
            ->select('b.*', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'));

        // Kata kunci mencari nama atau kode barang.
        if ($cari !== '') {
            $kw = "%{$cari}%";
            $query->where(function ($q) use ($kw) {
                $q->where('b.nama_barang', 'like', $kw)
                  ->orWhere('b.kode_barang', 'like', $kw);
            });
        }

        // Filter kategori terpisah dari kolom pencarian.
        if ($kategori !== '') {
            $query->where('b.kategori', $kategori);
        }

        $barang    = $query->orderBy('b.nama_barang')->get();
        $keranjang = Keranjang::semua();

        return view('transaksi', compact('barang', 'keranjang', 'cari', 'kategori', 'kategoris'));
    }

    // Halaman cek stok & harga, hanya lihat (FR-16 / UC-16)
    public function stokHarga(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        $query = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->where('b.status_aktif', 1)
            ->select('b.*', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'));

        if ($cari !== '') {
            $kw = "%$cari%";
            $query->where(function ($q) use ($kw) {
                $q->where('b.nama_barang', 'like', $kw)
                  ->orWhere('b.kode_barang', 'like', $kw)
                  ->orWhere('b.kategori', 'like', $kw)
                  ->orWhere('b.merek', 'like', $kw);
            });
        }

        $barang = $query->orderBy('b.nama_barang')->get();

        return view('stok_harga', compact('barang', 'cari'));
    }

    public function tambahItem(Request $request)
    {
        $id_barang = (int) $request->id_barang;

        $brg = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->where('b.id_barang', $id_barang)
            ->where('b.status_aktif', 1)
            ->select('b.id_barang', 'b.nama_barang', 'b.harga_jual', 'b.satuan', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'))
            ->first();

        if (!$brg) {
            return back()->with('error', 'Barang tidak ditemukan atau sudah dinonaktifkan.');
        }

        if ($brg->stok_akhir <= 0) {
            return back()->with('error', "Stok sudah habis! {$brg->nama_barang} tidak tersedia untuk dijual.");
        }

        $qty_sekarang = Keranjang::jumlah($id_barang);

        if (($qty_sekarang + 1) > $brg->stok_akhir) {
            return back()->with('error', "Stok tidak mencukupi! {$brg->nama_barang} hanya tersisa {$brg->stok_akhir} {$brg->satuan}.");
        }

        Keranjang::set($id_barang, [
            'nama_barang' => $brg->nama_barang,
            'harga_jual'  => (float) $brg->harga_jual,
            'satuan'      => $brg->satuan,
            'stok_maks'   => (int) $brg->stok_akhir,
            'jumlah'      => $qty_sekarang + 1,
        ]);

        return redirect()->route('transaksi.index');
    }

    public function ubahQty($aksi, $id)
    {
        $idBarang = (int) $id;
        $aksi = (string) $aksi;

        // Periksa stok database terbaru sebelum menambah jumlah dari tombol +.
        if ($aksi === 'tambah') {
            $barang = DB::table('barang as b')
                ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
                ->where('b.id_barang', $idBarang)
                ->where('b.status_aktif', 1)
                ->select('b.nama_barang', 'b.satuan', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'))
                ->first();

            if (!$barang || (int) $barang->stok_akhir <= 0) {
                return back()->with('error', 'Stok sudah habis! ' . ($barang->nama_barang ?? 'Barang') . ' tidak tersedia untuk dijual.');
            }

            if (Keranjang::jumlah($idBarang) + 1 > (int) $barang->stok_akhir) {
                return back()->with('error', "Stok tidak mencukupi! {$barang->nama_barang} hanya tersisa {$barang->stok_akhir} {$barang->satuan}.");
            }
        }

        Keranjang::ubah($aksi, $idBarang);
        return redirect()->route('transaksi.index');
    }

    // Mengubah jumlah barang dengan mengetik angka langsung pada keranjang.
    public function updateQty(Request $request, $id)
    {
        $data = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ], [
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer'  => 'Jumlah barang harus berupa angka bulat.',
            'jumlah.min'      => 'Jumlah barang minimal 1.',
        ]);

        $id_barang = (int) $id;
        $keranjang = Keranjang::semua();

        if (!isset($keranjang[$id_barang])) {
            return back()->with('error', 'Barang tidak ditemukan di keranjang.');
        }

        // Ambil stok terbaru dari database agar jumlah tidak melebihi stok tersedia.
        $barang = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->where('b.id_barang', $id_barang)
            ->where('b.status_aktif', 1)
            ->select('b.nama_barang', 'b.satuan', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'))
            ->first();

        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan atau sudah tidak aktif.');
        }

        $jumlah = (int) $data['jumlah'];
        $stok   = (int) $barang->stok_akhir;

        if ($jumlah > $stok) {
            return back()->with('error', $stok <= 0 ? "Stok sudah habis! {$barang->nama_barang} tidak tersedia untuk dijual." : "Stok tidak mencukupi! {$barang->nama_barang} hanya tersisa {$stok} {$barang->satuan}.");
        }

        $item = $keranjang[$id_barang];
        $item['jumlah'] = $jumlah;
        $item['stok_maks'] = $stok;
        Keranjang::set($id_barang, $item);

        return redirect()->route('transaksi.index')->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    public function prosesBayar(Request $request)
    {
        $request->validate([
            'jumlah_bayar'    => 'required|numeric|min:0',
            'email_pelanggan' => 'nullable|email|max:100',
        ]);

        $keranjang    = Keranjang::semua();
        $jumlah_bayar = (float) $request->jumlah_bayar;
        $email        = trim((string) $request->email_pelanggan);

        if (Keranjang::kosong()) {
            return back()->with('error', 'Keranjang belanja masih kosong!');
        }

        $id_pengguna = SesiLogin::idPengguna();
        $no_nota     = 'TRX-' . date('ymdHis');

        DB::beginTransaction();
        try {
            // Hitung ulang dari database (harga & stok terkini), bukan dari data browser
            $baris = [];
            $total_harga = 0;

            foreach ($keranjang as $id_brg => $item) {
                $brg = DB::table('barang')->where('id_barang', $id_brg)->first();
                if (!$brg || !$brg->status_aktif) {
                    throw new \RuntimeException("Barang \"{$item['nama_barang']}\" sudah tidak aktif. Hapus dari keranjang.");
                }

                $stok = StokService::kunci((int) $id_brg);
                $qty  = (int) $item['jumlah'];

                if ($qty > $stok->stok_akhir) {
                    throw new \RuntimeException($stok->stok_akhir <= 0 ? "Stok sudah habis! {$brg->nama_barang} tidak tersedia untuk dijual." : "Stok tidak mencukupi! {$brg->nama_barang} hanya tersisa {$stok->stok_akhir} {$brg->satuan}.");
                }

                $harga    = (float) $brg->harga_jual;
                $subtotal = $qty * $harga;
                $total_harga += $subtotal;

                $baris[] = [$id_brg, $qty, $harga, $subtotal];
            }

            if ($jumlah_bayar < $total_harga) {
                throw new \RuntimeException('Uang pembayaran kurang dari total tagihan (Rp ' . number_format($total_harga, 0, ',', '.') . ')!');
            }

            $kembalian = $jumlah_bayar - $total_harga;

            $id_transaksi = DB::table('transaksi_penjualan')->insertGetId([
                'id_pengguna'       => $id_pengguna,
                'no_nota'           => $no_nota,
                'tanggal_transaksi' => now(),
                'total_harga'       => $total_harga,
                'jumlah_bayar'      => $jumlah_bayar,
                'kembalian'         => $kembalian,
            ]);

            foreach ($baris as [$id_brg, $qty, $harga, $subtotal]) {
                DB::table('detail_transaksi')->insert([
                    'id_transaksi'         => $id_transaksi,
                    'id_barang'            => $id_brg,
                    'jumlah'               => $qty,
                    'harga_saat_transaksi' => $harga,
                    'subtotal'             => $subtotal,
                ]);

                StokService::kurang((int) $id_brg, $qty);
            }

            // Catat jurnal penjualan (Debit Kas, Kredit Pendapatan)
            JurnalService::postingPenjualan((int) $id_transaksi);

            DB::commit();
            Keranjang::kosongkan();

            // Setelah transaksi tersimpan, langsung buka halaman nota.
            // Halaman ini menyediakan tombol cetak dan form kirim email ulang.
            $respon = redirect()->route('transaksi.nota', $id_transaksi)
                ->with('success', "Transaksi berhasil! No. Nota: $no_nota • Kembalian: Rp " . number_format($kembalian, 0, ',', '.'));

            // Opsional: kirim nota ke email pelanggan. Gagal kirim tidak membatalkan transaksi.
            if ($email !== '') {
                [$ok, $pesan] = NotaService::kirimEmail((int) $id_transaksi, $email);
                $respon->with($ok ? 'email_ok' : 'email_gagal', $pesan);
            }

            return $respon;
        } catch (\Throwable $e) {
            DB::rollBack();
            $pesan = $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Gagal memproses transaksi. Silakan coba kembali.';
            return back()->with('error', $pesan);
        }
    }

    // Nota untuk dicetak (FR-15 / UC-15)
    // Kirim (ulang) nota ke email pelanggan dari halaman nota
    public function kirimNotaEmail(Request $request, $id)
    {
        $data = $request->validate(['email_pelanggan' => 'required|email|max:100']);

        [$ok, $pesan] = NotaService::kirimEmail((int) $id, $data['email_pelanggan']);

        return back()->with($ok ? 'email_ok' : 'email_gagal', $pesan);
    }

    public function nota($id)
    {
        $data = NotaService::data((int) $id);
        abort_if(!$data, 404, 'Nota tidak ditemukan.');

        return view('nota', ['trx' => $data['trx'], 'detail' => $data['detail']]);
    }
}
