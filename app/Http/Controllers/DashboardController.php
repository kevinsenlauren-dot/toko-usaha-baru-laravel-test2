<?php

namespace App\Http\Controllers;

use App\Models\SesiLogin;
use Illuminate\Support\Facades\DB;
use App\Services\JurnalService;

class DashboardController extends Controller
{
    public function admin()
    {
        $data = $this->getStatistikHarian();

        // Barang aktif dengan stok <= batas minimum
        $stokTipis = DB::selectOne("
            SELECT COUNT(*) AS jumlah
            FROM barang b
            LEFT JOIN detail_stok ds ON b.id_barang = ds.id_barang
            WHERE b.status_aktif = 1 AND COALESCE(ds.stok_akhir, 0) <= b.stok_minimum
        ");
        $data['jumlah_stok_tipis'] = $stokTipis->jumlah ?? 0;

        // Pemasukan & pengeluaran bulan berjalan (FR-03)
        $awal  = now()->startOfMonth();
        $akhir = now()->endOfMonth();

        // Pastikan transaksi/barang masuk lama sudah masuk jurnal, lalu baca saldo akun
        JurnalService::sinkron();
        $periode = $awal->format('Y-m-01');
        $data['pemasukan_bulan']   = (float) JurnalService::saldoPeriode(JurnalService::PENDAPATAN, $periode)->saldo_akhir;
        $data['pengeluaran_bulan'] = (float) JurnalService::saldoPeriode(JurnalService::BEBAN, $periode)->saldo_akhir;

        // Penjualan 7 hari terakhir
        $mingguan = [];
        for ($i = 6; $i >= 0; $i--) {
            $hari = now()->startOfDay()->subDays($i);
            $total = (float) DB::table('transaksi_penjualan')
                ->whereBetween('tanggal_transaksi', [$hari->toDateTimeString(), $hari->copy()->endOfDay()->toDateTimeString()])
                ->sum('total_harga');
            $mingguan[] = (object) ['label' => $hari->format('d/m'), 'total' => $total];
        }
        $data['mingguan'] = $mingguan;
        $data['maks_mingguan'] = max(1, max(array_map(fn ($m) => $m->total, $mingguan)));

        // Status kasir: online bila punya sesi_login yang belum berakhir
        $data['status_kasir'] = DB::table('pengguna as p')
            ->leftJoin('sesi_login as s', function ($j) {
                $j->on('s.id_pengguna', '=', 'p.id_pengguna')->where('s.waktu_berakhir', '>', now());
            })
            ->where('p.peran', 'kasir')->where('p.status_aktif', 1)
            ->groupBy('p.id_pengguna', 'p.nama_lengkap')
            ->select('p.nama_lengkap', DB::raw('MAX(s.waktu_login) AS login_terakhir'), DB::raw('COUNT(s.id_sesi) AS sesi_aktif'))
            ->get();

        $data['nama_bulan'] = $awal->locale('id')->translatedFormat('F Y');

        return view('dashboard_admin', $data);
    }

    public function kasir()
    {
        return view('dashboard_kasir', $this->getStatistikHarian());
    }

    // Statistik omset & riwayat hari ini (dipakai Admin & Kasir)
    private function getStatistikHarian(): array
    {
        $hariIni = now()->startOfDay();
        $besok   = now()->startOfDay()->addDay();
        $kemarin = now()->startOfDay()->subDay();

        $rentang = fn ($dari, $sampai) => [$dari->toDateTimeString(), $sampai->copy()->subSecond()->toDateTimeString()];

        $omsetHariIni = (float) DB::table('transaksi_penjualan')
            ->whereBetween('tanggal_transaksi', $rentang($hariIni, $besok))->sum('total_harga');

        $jumlahNota = DB::table('transaksi_penjualan')
            ->whereBetween('tanggal_transaksi', $rentang($hariIni, $besok))->count();

        $omsetKemarin = (float) DB::table('transaksi_penjualan')
            ->whereBetween('tanggal_transaksi', $rentang($kemarin, $hariIni))->sum('total_harga');

        $itemTerjual = (int) DB::table('detail_transaksi as dt')
            ->join('transaksi_penjualan as tp', 'dt.id_transaksi', '=', 'tp.id_transaksi')
            ->whereBetween('tp.tanggal_transaksi', $rentang($hariIni, $besok))
            ->sum('dt.jumlah');

        $riwayat = DB::table('transaksi_penjualan as tp')
            ->leftJoin('pengguna as p', 'tp.id_pengguna', '=', 'p.id_pengguna')
            ->whereBetween('tp.tanggal_transaksi', $rentang($hariIni, $besok))
            ->orderByDesc('tp.tanggal_transaksi')
            ->select('tp.id_transaksi', 'tp.no_nota', 'tp.tanggal_transaksi', 'tp.total_harga', 'p.nama_lengkap as kasir')
            ->get();

        if ($omsetKemarin > 0) {
            $persen = (($omsetHariIni - $omsetKemarin) / $omsetKemarin) * 100;
        } else {
            $persen = ($omsetHariIni > 0) ? 100 : 0;
        }

        return [
            'nama_user'        => SesiLogin::nama(),
            'omset'            => $omsetHariIni,
            'persen'           => $persen,
            'jumlah_transaksi' => $jumlahNota,
            'total_item'       => $itemTerjual,
            'riwayat'          => $riwayat,
        ];
    }
}
