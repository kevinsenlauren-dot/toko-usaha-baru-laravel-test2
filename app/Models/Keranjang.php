<?php

namespace App\Models;

/**
 * Keranjang belanja kasir yang disimpan di session.
 * Bentuk: [id_barang => ['nama_barang','harga_jual','satuan','stok_maks','jumlah']]
 * Semua akses session keranjang berada di sini (bukan di controller).
 */
class Keranjang
{
    private const KUNCI = 'keranjang';

    public static function semua(): array
    {
        return session(self::KUNCI, []);
    }

    public static function kosong(): bool
    {
        return empty(self::semua());
    }

    public static function jumlah(int $idBarang): int
    {
        return (int) (self::semua()[$idBarang]['jumlah'] ?? 0);
    }

    public static function set(int $idBarang, array $item): void
    {
        $k = self::semua();
        $k[$idBarang] = $item;
        session([self::KUNCI => $k]);
    }

    /** aksi: tambah | kurang | hapus (tambah dibatasi stok_maks). */
    public static function ubah(string $aksi, int $idBarang): void
    {
        $k = self::semua();
        if (!isset($k[$idBarang])) {
            return;
        }

        if ($aksi === 'tambah' && $k[$idBarang]['jumlah'] < $k[$idBarang]['stok_maks']) {
            $k[$idBarang]['jumlah']++;
        } elseif ($aksi === 'kurang') {
            $k[$idBarang]['jumlah']--;
            if ($k[$idBarang]['jumlah'] <= 0) {
                unset($k[$idBarang]);
            }
        } elseif ($aksi === 'hapus') {
            unset($k[$idBarang]);
        }

        session([self::KUNCI => $k]);
    }

    public static function kosongkan(): void
    {
        session()->forget(self::KUNCI);
    }
}
