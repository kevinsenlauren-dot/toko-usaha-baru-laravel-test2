<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Semua perubahan stok melewati class ini agar rumus tetap konsisten:
 * stok_akhir = stok_awal + total_masuk - total_keluar
 * Panggil di dalam DB::transaction().
 */
class StokService
{
    /** Ambil baris stok barang dan kunci barisnya; buat bila belum ada. */
    public static function kunci(int $idBarang): object
    {
        $row = DB::table('detail_stok')->where('id_barang', $idBarang)->lockForUpdate()->first();

        if (!$row) {
            DB::table('detail_stok')->insert([
                'id_barang'    => $idBarang,
                'periode'      => now()->toDateString(),
                'stok_awal'    => 0,
                'total_masuk'  => 0,
                'total_keluar' => 0,
                'stok_akhir'   => 0,
            ]);
            $row = DB::table('detail_stok')->where('id_barang', $idBarang)->lockForUpdate()->first();
        }

        return $row;
    }

    public static function tambah(int $idBarang, int $qty): void
    {
        self::kunci($idBarang);
        DB::table('detail_stok')->where('id_barang', $idBarang)->update([
            'total_masuk' => DB::raw('total_masuk + ' . (int) $qty),
            'stok_akhir'  => DB::raw('stok_akhir + ' . (int) $qty),
        ]);
    }

    public static function kurang(int $idBarang, int $qty): void
    {
        self::kunci($idBarang);
        DB::table('detail_stok')->where('id_barang', $idBarang)->update([
            'total_keluar' => DB::raw('total_keluar + ' . (int) $qty),
            'stok_akhir'   => DB::raw('stok_akhir - ' . (int) $qty),
        ]);
    }

    /** Koreksi hasil opname: selisih dimasukkan ke stok_awal agar rumus tetap benar. */
    public static function koreksi(int $idBarang, int $selisih): void
    {
        self::kunci($idBarang);
        DB::table('detail_stok')->where('id_barang', $idBarang)->update([
            'stok_awal'  => DB::raw('stok_awal + (' . (int) $selisih . ')'),
            'stok_akhir' => DB::raw('stok_akhir + (' . (int) $selisih . ')'),
        ]);
    }
}
