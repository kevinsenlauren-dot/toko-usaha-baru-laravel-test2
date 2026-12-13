<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\JurnalService;

class LaporanController extends Controller
{
    // Laporan penjualan & pendapatan harian / bulanan (FR-11 / UC-11)
    public function penjualan(Request $request)
    {
        JurnalService::sinkron();
        $mode = $request->query('mode') === 'bulanan' ? 'bulanan' : 'harian';

        $tanggal = $this->tanggalValid($request->query('tanggal')) ?? now()->toDateString();
        $bulan   = $this->bulanValid($request->query('bulan')) ?? now()->format('Y-m');

        if ($mode === 'harian') {
            $dari = Carbon::parse($tanggal)->startOfDay();
            $sampai = Carbon::parse($tanggal)->endOfDay();
            $judulPeriode = Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
        } else {
            $dari = Carbon::parse($bulan . '-01')->startOfMonth();
            $sampai = Carbon::parse($bulan . '-01')->endOfMonth();
            $judulPeriode = $dari->locale('id')->translatedFormat('F Y');
        }
        $rentang = [$dari->toDateTimeString(), $sampai->toDateTimeString()];

        $nota = DB::table('transaksi_penjualan as tp')
            ->leftJoin('pengguna as p', 'tp.id_pengguna', '=', 'p.id_pengguna')
            ->leftJoin('detail_transaksi as dt', 'tp.id_transaksi', '=', 'dt.id_transaksi')
            ->whereBetween('tp.tanggal_transaksi', $rentang)
            ->groupBy('tp.id_transaksi', 'tp.no_nota', 'tp.tanggal_transaksi', 'tp.total_harga', 'p.nama_lengkap')
            ->orderByDesc('tp.tanggal_transaksi')
            ->select('tp.id_transaksi', 'tp.no_nota', 'tp.tanggal_transaksi', 'tp.total_harga', 'p.nama_lengkap as kasir',
                     DB::raw('COALESCE(SUM(dt.jumlah),0) AS total_item'))
            ->get();

        $perBarang = DB::table('detail_transaksi as dt')
            ->join('transaksi_penjualan as tp', 'dt.id_transaksi', '=', 'tp.id_transaksi')
            ->join('barang as b', 'dt.id_barang', '=', 'b.id_barang')
            ->whereBetween('tp.tanggal_transaksi', $rentang)
            ->groupBy('b.id_barang', 'b.nama_barang', 'b.satuan')
            ->orderByDesc(DB::raw('SUM(dt.subtotal)'))
            ->select('b.nama_barang', 'b.satuan', DB::raw('SUM(dt.jumlah) AS qty'), DB::raw('SUM(dt.subtotal) AS pendapatan'))
            ->get();

        $perHari = collect();
        if ($mode === 'bulanan') {
            $perHari = $nota->groupBy(fn ($n) => substr($n->tanggal_transaksi, 0, 10))
                ->map(fn ($g) => (object) [
                    'jumlah_nota' => $g->count(),
                    'total_item'  => $g->sum('total_item'),
                    'pendapatan'  => $g->sum('total_harga'),
                ])->sortKeys();
        }

        // Pendapatan diambil dari jurnal: saldo akhir akun Pendapatan Penjualan (4101)
        if ($mode === 'harian') {
            $pendapatan = JurnalService::mutasiRentang(JurnalService::PENDAPATAN, $tanggal, $tanggal);
        } else {
            $pendapatan = (float) JurnalService::saldoPeriode(JurnalService::PENDAPATAN, $bulan . '-01')->saldo_akhir;
        }

        $ringkasan = (object) [
            'pendapatan'  => $pendapatan,
            'jumlah_nota' => $nota->count(),
            'total_item'  => (int) $nota->sum('total_item'),
        ];

        return view('laporan.penjualan', compact('mode', 'tanggal', 'bulan', 'judulPeriode', 'nota', 'perBarang', 'perHari', 'ringkasan'));
    }

    // Laporan pengeluaran pembelian barang bulanan (FR-12 / UC-12)
    public function pengeluaran(Request $request)
    {
        JurnalService::sinkron();
        $bulan = $this->bulanValid($request->query('bulan')) ?? now()->format('Y-m');
        $awal  = Carbon::parse($bulan . '-01')->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();
        $judulPeriode = $awal->locale('id')->translatedFormat('F Y');

        $pembelian = DB::table('barang_masuk as bm')
            ->leftJoin('distributor as d', 'bm.id_distributor', '=', 'd.id_distributor')
            ->whereBetween('bm.tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->orderByDesc('bm.tanggal')->orderByDesc('bm.id_barang_masuk')
            ->select('bm.id_barang_masuk', 'bm.tanggal', 'bm.no_referensi', 'bm.total_pembelian', 'd.nama_distributor')
            ->get();

        $perDistributor = $pembelian->groupBy('nama_distributor')
            ->map(fn ($g) => (object) ['jumlah' => $g->count(), 'total' => $g->sum('total_pembelian')])
            ->sortByDesc('total');

        $perBarang = DB::table('detail_barang_masuk as dbm')
            ->join('barang_masuk as bm', 'dbm.id_barang_masuk', '=', 'bm.id_barang_masuk')
            ->join('barang as b', 'dbm.id_barang', '=', 'b.id_barang')
            ->whereBetween('bm.tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->groupBy('b.id_barang', 'b.nama_barang', 'b.satuan')
            ->orderByDesc(DB::raw('SUM(dbm.subtotal)'))
            ->select('b.nama_barang', 'b.satuan', DB::raw('SUM(dbm.jumlah) AS qty'), DB::raw('SUM(dbm.subtotal) AS biaya'))
            ->get();

        // Total pengeluaran = saldo akhir akun Beban Pembelian (5101); pemasukan = saldo akhir Pendapatan (4101)
        $periode = $awal->format('Y-m-01');
        $totalPengeluaran = (float) JurnalService::saldoPeriode(JurnalService::BEBAN, $periode)->saldo_akhir;
        $pemasukan        = (float) JurnalService::saldoPeriode(JurnalService::PENDAPATAN, $periode)->saldo_akhir;

        return view('laporan.pengeluaran', compact('bulan', 'judulPeriode', 'pembelian', 'perDistributor', 'perBarang', 'totalPengeluaran', 'pemasukan'));
    }

    private function tanggalValid($v): ?string
    {
        return (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v)) ? $v : null;
    }

    private function bulanValid($v): ?string
    {
        return (is_string($v) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $v)) ? $v : null;
    }
}
