<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Model tabel `sesi_login` sekaligus satu-satunya pintu akses data sesi pengguna.
 * Controller & middleware memanggil method di sini, bukan session() langsung.
 */
class SesiLogin extends Model
{
    protected $table = 'sesi_login';
    protected $primaryKey = 'id_sesi';
    public $timestamps = false;
    protected $guarded = [];

    // ---------- Membaca data sesi aktif ----------

    public static function idPengguna(): ?int
    {
        $id = session('id_pengguna');
        return $id === null ? null : (int) $id;
    }

    public static function nama(): ?string
    {
        return session('nama_lengkap');
    }

    public static function peran(): ?string
    {
        return session('peran');
    }

    public static function token(): ?string
    {
        return session('sesi_token');
    }

    public static function sudahLogin(): bool
    {
        return self::peran() !== null && self::token() !== null;
    }

    public static function adalahAdmin(): bool
    {
        return self::peran() === 'admin';
    }

    public static function adalahPengguna(int $idPengguna): bool
    {
        return self::idPengguna() === $idPengguna;
    }

    /** Nama route dashboard sesuai peran pengguna yang sedang login. */
    public static function ruteDashboard(): string
    {
        return self::adalahAdmin() ? 'dashboard.admin' : 'dashboard.kasir';
    }

    // ---------- Siklus hidup sesi ----------

    /** Dipanggil saat login berhasil: catat sesi di database dan simpan identitas ke session. */
    public static function mulai(Pengguna $user): void
    {
        session()->regenerate();

        $token = Str::random(64);
        self::create([
            'id_pengguna'    => $user->id_pengguna,
            'token'          => $token,
            'waktu_login'    => now(),
            'waktu_berakhir' => now()->addMinutes(self::umurMenit()),
        ]);

        session([
            'id_pengguna'  => $user->id_pengguna,
            'nama_lengkap' => $user->nama_lengkap,
            'peran'        => $user->peran,
            'sesi_token'   => $token,
        ]);
    }

    /** Dipanggil saat logout: akhiri sesi di database lalu kosongkan session. */
    public static function akhiri(): void
    {
        if (self::token()) {
            self::where('token', self::token())->update(['waktu_berakhir' => now()]);
        }
        self::bersihkan();
    }

    public static function bersihkan(): void
    {
        session()->flush();
    }

    /** Sinkronkan nama/peran di session setelah akun sendiri diubah. */
    public static function perbarui(string $nama, string $peran): void
    {
        session(['nama_lengkap' => $nama, 'peran' => $peran]);
    }

    /**
     * Validasi sesi pada setiap request. Mengembalikan null bila sah,
     * atau pesan kesalahan bila pengguna harus login ulang. Sesi yang sah diperpanjang.
     */
    public static function validasi(): ?string
    {
        if (!self::sudahLogin()) {
            return 'Silakan login terlebih dahulu.';
        }

        $sesi = DB::table('sesi_login as s')
            ->join('pengguna as p', 'p.id_pengguna', '=', 's.id_pengguna')
            ->where('s.token', self::token())
            ->where('p.status_aktif', 1)
            ->select('s.id_sesi', 's.waktu_berakhir')
            ->first();

        if (!$sesi || strtotime($sesi->waktu_berakhir) < time()) {
            return 'Sesi Anda telah berakhir. Silakan login kembali.';
        }

        // Perpanjang maksimal 1x per 5 menit agar ringan
        $umur = self::umurMenit() * 60;
        if (strtotime($sesi->waktu_berakhir) - time() < $umur - 300) {
            self::where('id_sesi', $sesi->id_sesi)->update(['waktu_berakhir' => now()->addSeconds($umur)]);
        }

        return null;
    }

    private static function umurMenit(): int
    {
        return (int) config('session.lifetime', 120);
    }
}
