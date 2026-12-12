<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Jurnal umum sederhana sesuai ERD (akun, jurnal_umum, detail_jurnal, saldo_akun).
 *  Penjualan : Debit Kas (1101)            | Kredit Pendapatan Penjualan (4101) per barang
 *  Pembelian : Debit Beban Pembelian (5101) per barang | Kredit Kas (1101)
 * Laporan membaca saldo akun dari jurnal, bukan menjumlah ulang tabel transaksi.
 */
class JurnalService
{
    const KAS = '1101';
    const PENDAPATAN = '4101';
    const BEBAN = '5101';

    private const DEFAULT_AKUN = [
        self::KAS        => ['Kas', 'Aset'],
        self::PENDAPATAN => ['Pendapatan Penjualan', 'Pendapatan'],
        self::BEBAN      => ['Beban Pembelian', 'Beban'],
    ];

    private static array $cache = [];

    public static function akun(string $kode): object
    {
        if (!isset(self::$cache[$kode])) {
            $row = DB::table('akun')->where('kode_akun', $kode)->first();
            if (!$row) {
                [$nama, $jenis] = self::DEFAULT_AKUN[$kode];
                DB::table('akun')->insert(['kode_akun' => $kode, 'nama_akun' => $nama, 'jenis_akun' => $jenis]);
                $row = DB::table('akun')->where('kode_akun', $kode)->first();
            }
            self::$cache[$kode] = $row;
        }
        return self::$cache[$kode];
    }

    /** Jurnal penjualan (idempoten: satu transaksi hanya satu jurnal). */
    public static function postingPenjualan(int $idTransaksi, bool $hitung = true): void
    {
        if (DB::table('jurnal_umum')->where('id_transaksi', $idTransaksi)->exists()) {
            return;
        }
        $trx = DB::table('transaksi_penjualan')->where('id_transaksi', $idTransaksi)->first();
        if (!$trx) {
            return;
        }
        $detail = DB::table('detail_transaksi')->where('id_transaksi', $idTransaksi)->get();

        $idJurnal = DB::table('jurnal_umum')->insertGetId([
            'id_transaksi' => $idTransaksi,
            'tanggal'      => substr($trx->tanggal_transaksi, 0, 10),
            'keterangan'   => 'Penjualan ' . $trx->no_nota,
        ]);

        $kas = self::akun(self::KAS)->id_akun;
        $pdt = self::akun(self::PENDAPATAN)->id_akun;

        DB::table('detail_jurnal')->insert([
            'id_jurnal' => $idJurnal, 'id_akun' => $kas, 'id_barang' => null,
            'debit' => $trx->total_harga, 'kredit' => 0,
        ]);
        foreach ($detail as $d) {
            DB::table('detail_jurnal')->insert([
                'id_jurnal' => $idJurnal, 'id_akun' => $pdt, 'id_barang' => $d->id_barang,
                'debit' => 0, 'kredit' => $d->subtotal,
            ]);
        }

        if ($hitung) {
            self::hitungSaldo([self::KAS, self::PENDAPATAN]);
        }
    }

    /** Jurnal pembelian / barang masuk. */
    public static function postingPembelian(int $idBarangMasuk, bool $hitung = true): void
    {
        if (DB::table('jurnal_umum')->where('id_barang_masuk', $idBarangMasuk)->exists()) {
            return;
        }
        $bm = DB::table('barang_masuk')->where('id_barang_masuk', $idBarangMasuk)->first();
        if (!$bm) {
            return;
        }
        $detail = DB::table('detail_barang_masuk')->where('id_barang_masuk', $idBarangMasuk)->get();

        $idJurnal = DB::table('jurnal_umum')->insertGetId([
            'id_barang_masuk' => $idBarangMasuk,
            'tanggal'         => $bm->tanggal,
            'keterangan'      => 'Pembelian barang' . ($bm->no_referensi ? ' ' . $bm->no_referensi : ' #' . $idBarangMasuk),
        ]);

        $kas = self::akun(self::KAS)->id_akun;
        $beb = self::akun(self::BEBAN)->id_akun;

        foreach ($detail as $d) {
            DB::table('detail_jurnal')->insert([
                'id_jurnal' => $idJurnal, 'id_akun' => $beb, 'id_barang' => $d->id_barang,
                'debit' => $d->subtotal, 'kredit' => 0,
            ]);
        }
        DB::table('detail_jurnal')->insert([
            'id_jurnal' => $idJurnal, 'id_akun' => $kas, 'id_barang' => null,
            'debit' => 0, 'kredit' => $bm->total_pembelian,
        ]);

        if ($hitung) {
            self::hitungSaldo([self::KAS, self::BEBAN]);
        }
    }

    /** Buat jurnal untuk transaksi / barang masuk lama yang belum terjurnal. */
    public static function sinkron(): int
    {
        $trx = DB::table('transaksi_penjualan as t')
            ->leftJoin('jurnal_umum as j', 'j.id_transaksi', '=', 't.id_transaksi')
            ->whereNull('j.id_jurnal')->pluck('t.id_transaksi');
        $bm = DB::table('barang_masuk as b')
            ->leftJoin('jurnal_umum as j', 'j.id_barang_masuk', '=', 'b.id_barang_masuk')
            ->whereNull('j.id_jurnal')->pluck('b.id_barang_masuk');

        $jumlah = count($trx) + count($bm);
        if ($jumlah === 0) {
            return 0;
        }

        DB::transaction(function () use ($trx, $bm) {
            foreach ($trx as $id) { self::postingPenjualan((int) $id, false); }
            foreach ($bm as $id)  { self::postingPembelian((int) $id, false); }
            self::hitungSaldo([self::KAS, self::PENDAPATAN, self::BEBAN]);
        });

        return $jumlah;
    }

    /**
     * Hitung ulang saldo_akun per bulan dari detail_jurnal.
     * Aset (Kas) saldo awalnya melanjutkan bulan sebelumnya; Pendapatan & Beban mulai dari 0 tiap bulan.
     * Saldo normal: Aset/Beban = debit - kredit; Pendapatan = kredit - debit.
     */
    public static function hitungSaldo(array $kodeAkun): void
    {
        foreach ($kodeAkun as $kode) {
            $akun = self::akun($kode);

            $rows = DB::table('detail_jurnal as dj')
                ->join('jurnal_umum as ju', 'dj.id_jurnal', '=', 'ju.id_jurnal')
                ->where('dj.id_akun', $akun->id_akun)
                ->selectRaw("DATE_FORMAT(ju.tanggal, '%Y-%m-01') AS periode, SUM(dj.debit) AS d, SUM(dj.kredit) AS k")
                ->groupByRaw("DATE_FORMAT(ju.tanggal, '%Y-%m-01')")
                ->orderBy('periode')
                ->get();

            DB::table('saldo_akun')->where('id_akun', $akun->id_akun)->delete();

            $bawa = 0.0;
            foreach ($rows as $r) {
                $d = (float) $r->d;
                $k = (float) $r->k;
                $bersih = $akun->jenis_akun === 'Pendapatan' ? ($k - $d) : ($d - $k);
                $awal = $akun->jenis_akun === 'Aset' ? $bawa : 0.0;
                $akhir = $awal + $bersih;

                DB::table('saldo_akun')->insert([
                    'id_akun' => $akun->id_akun, 'periode' => $r->periode,
                    'saldo_awal' => $awal, 'total_debit' => $d, 'total_kredit' => $k, 'saldo_akhir' => $akhir,
                ]);
                $bawa = $akhir;
            }
        }
    }

    /** Saldo akun pada satu periode (bulan). Bulan tanpa jurnal: Kas melanjutkan saldo terakhir, lainnya 0. */
    public static function saldoPeriode(string $kode, string $periode): object
    {
        $akun = self::akun($kode);
        $row = DB::table('saldo_akun')->where('id_akun', $akun->id_akun)->where('periode', $periode)->first();
        if ($row) {
            return $row;
        }

        $akhir = 0.0;
        if ($akun->jenis_akun === 'Aset') {
            $akhir = (float) (DB::table('saldo_akun')->where('id_akun', $akun->id_akun)
                ->where('periode', '<', $periode)->orderByDesc('periode')->value('saldo_akhir') ?? 0);
        }
        return (object) ['saldo_awal' => $akhir, 'total_debit' => 0, 'total_kredit' => 0, 'saldo_akhir' => $akhir];
    }

    /** Saldo bersih akun pada rentang tanggal (untuk laporan harian). */
    public static function mutasiRentang(string $kode, string $dari, string $sampai): float
    {
        $akun = self::akun($kode);
        $r = DB::table('detail_jurnal as dj')
            ->join('jurnal_umum as ju', 'dj.id_jurnal', '=', 'ju.id_jurnal')
            ->where('dj.id_akun', $akun->id_akun)
            ->whereBetween('ju.tanggal', [$dari, $sampai])
            ->selectRaw('COALESCE(SUM(dj.debit),0) AS d, COALESCE(SUM(dj.kredit),0) AS k')->first();

        return $akun->jenis_akun === 'Pendapatan' ? ((float) $r->k - (float) $r->d) : ((float) $r->d - (float) $r->k);
    }
}
