<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotaMail;

/** Mengambil data nota dan mengirimkannya ke email pelanggan (opsional). */
class NotaService
{
    /** @return array{trx: object, detail: \Illuminate\Support\Collection}|null */
    public static function data(int $idTransaksi): ?array
    {
        $trx = DB::table('transaksi_penjualan as tp')
            ->leftJoin('pengguna as p', 'tp.id_pengguna', '=', 'p.id_pengguna')
            ->where('tp.id_transaksi', $idTransaksi)
            ->select('tp.*', 'p.nama_lengkap as kasir')
            ->first();

        if (!$trx) {
            return null;
        }

        $detail = DB::table('detail_transaksi as dt')
            ->join('barang as b', 'dt.id_barang', '=', 'b.id_barang')
            ->where('dt.id_transaksi', $trx->id_transaksi)
            ->select('dt.*', 'b.nama_barang', 'b.satuan')
            ->orderBy('dt.id_detail_transaksi')
            ->get();

        return ['trx' => $trx, 'detail' => $detail];
    }

    /** @return array{0: bool, 1: string} [berhasil, pesan untuk ditampilkan] */
    public static function kirimEmail(int $idTransaksi, string $email): array
    {
        $data = self::data($idTransaksi);
        if (!$data) {
            return [false, 'Nota tidak ditemukan.'];
        }

        if (config('mail.default') === 'log') {
            return [false, 'Pengiriman email belum diatur (MAIL_MAILER masih "log"). Isi pengaturan SMTP di file .env. Transaksi tetap tersimpan.'];
        }

        try {
            Mail::to($email)->send(new NotaMail($data['trx'], $data['detail']));
        } catch (\Throwable $e) {
            // Detail teknis masuk log server, jangan tampilkan kredensial/DSN SMTP ke pengguna.
            report($e);
            $pesan = 'Transaksi tersimpan, tetapi email gagal dikirim. Periksa konfigurasi SMTP (host, port, username, dan App Password), lalu coba kirim ulang dari halaman nota.';

            if (str_contains(strtolower($e->getMessage()), 'authentication required') || str_contains(strtolower($e->getMessage()), '535')) {
                $pesan = 'Transaksi tersimpan, tetapi server email menolak autentikasi. Periksa username dan App Password SMTP, lalu coba kirim ulang.';
            }

            return [false, $pesan];
        }

        return [true, 'Nota ' . $data['trx']->no_nota . ' berhasil dikirim ke ' . $email . '.'];
    }
}
