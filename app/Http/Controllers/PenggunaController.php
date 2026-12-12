<?php

namespace App\Http\Controllers;

use App\Models\SesiLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

// Mengelola akun pengguna & peran (FR-13 / UC-13)
class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = DB::table('pengguna')->orderByDesc('status_aktif')->orderBy('peran')->orderBy('nama_lengkap')->get();
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.form', ['pengguna' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:pengguna,username',
            'email'        => 'required|email|max:100',
            'password'     => 'required|string|min:8|max:100',
            'peran'        => ['required', Rule::in(['admin', 'kasir'])],
        ]);

        DB::table('pengguna')->insert([
            'nama_lengkap' => $data['nama_lengkap'],
            'username'     => $data['username'],
            'email'        => $data['email'],
            'kata_sandi'   => Hash::make($data['password']),
            'peran'        => $data['peran'],
            'status_aktif' => 1,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pengguna = DB::table('pengguna')->where('id_pengguna', (int) $id)->first();
        abort_if(!$pengguna, 404);
        return view('pengguna.form', compact('pengguna'));
    }

    public function update(Request $request, $id)
    {
        $id = (int) $id;
        $p = DB::table('pengguna')->where('id_pengguna', $id)->first();
        abort_if(!$p, 404);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:pengguna,username,' . $id . ',id_pengguna',
            'email'        => 'required|email|max:100',
            'password'     => 'nullable|string|min:8|max:100',
            'peran'        => ['required', Rule::in(['admin', 'kasir'])],
        ]);

        // ID-01 (id_pengguna=1) adalah Super Administrator permanen.
        if ($this->isSuperAdmin($id) && $data['peran'] !== 'admin') {
            return back()->withInput()->with('error', 'Peran akun ID-01 dikunci sebagai Super Administrator.');
        }

        if ($p->peran === 'admin' && $data['peran'] !== 'admin' && $this->adminAktifLain($id) === 0) {
            return back()->withInput()->with('error', 'Tidak bisa mengubah peran: harus tersisa minimal satu Administrator aktif.');
        }

        $ubah = [
            'nama_lengkap' => $data['nama_lengkap'],
            'username'     => $data['username'],
            'email'        => $data['email'],
            'peran'        => $data['peran'],
        ];
        if (!empty($data['password'])) {
            $ubah['kata_sandi'] = Hash::make($data['password']);
        }

        DB::table('pengguna')->where('id_pengguna', $id)->update($ubah);

        // Jika yang diubah akun sendiri, sinkronkan sesi
        if (SesiLogin::adalahPengguna($id)) {
            SesiLogin::perbarui($data['nama_lengkap'], $data['peran']);
        }

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggle($id)
    {
        $id = (int) $id;
        $p = DB::table('pengguna')->where('id_pengguna', $id)->first();
        abort_if(!$p, 404);

        if ($this->isSuperAdmin($id)) {
            return back()->with('error', 'Akun ID-01 adalah Super Administrator dan tidak dapat dinonaktifkan.');
        }
        if (SesiLogin::adalahPengguna($id)) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang dipakai.');
        }
        if ($p->status_aktif && $p->peran === 'admin' && $this->adminAktifLain($id) === 0) {
            return back()->with('error', 'Harus tersisa minimal satu Administrator aktif.');
        }

        DB::table('pengguna')->where('id_pengguna', $id)->update(['status_aktif' => $p->status_aktif ? 0 : 1]);
        return back()->with('success', $p->nama_lengkap . ($p->status_aktif ? ' dinonaktifkan.' : ' diaktifkan.'));
    }

    public function destroy($id)
    {
        $id = (int) $id;
        $p = DB::table('pengguna')->where('id_pengguna', $id)->first();
        abort_if(!$p, 404);

        if ($this->isSuperAdmin($id)) {
            return back()->with('error', 'Akun ID-01 adalah Super Administrator dan tidak dapat dihapus.');
        }
        if (SesiLogin::adalahPengguna($id)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }
        if ($p->peran === 'admin' && $p->status_aktif && $this->adminAktifLain($id) === 0) {
            return back()->with('error', 'Harus tersisa minimal satu Administrator aktif.');
        }

        // Akun yang sudah punya riwayat transaksi/pencatatan tidak boleh dihapus (menjaga riwayat)
        $dipakai = DB::table('transaksi_penjualan')->where('id_pengguna', $id)->exists()
            || DB::table('barang_masuk')->where('id_pengguna', $id)->exists()
            || DB::table('riwayat_harga')->where('id_pengguna', $id)->exists()
            || DB::table('log_opname')->where('id_pengguna', $id)->exists();

        if ($dipakai) {
            return back()->with('error', "{$p->nama_lengkap} sudah memiliki riwayat transaksi/pencatatan sehingga tidak bisa dihapus. Gunakan tombol Nonaktifkan.");
        }

        DB::table('pengguna')->where('id_pengguna', $id)->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    /** ID-01 ditetapkan pada record utama dengan id_pengguna = 1. */
    private function isSuperAdmin(int $id): bool
    {
        return $id === 1;
    }

    private function adminAktifLain(int $kecualiId): int
    {
        return DB::table('pengguna')->where('peran', 'admin')->where('status_aktif', 1)
            ->where('id_pengguna', '!=', $kecualiId)->count();
    }
}
