<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Mengelola data distributor (FR-06 / UC-06)
class DistributorController extends Controller
{
    public function index()
    {
        $distributor = DB::table('distributor')
            ->orderByDesc('status_aktif')
            ->orderBy('nama_distributor')
            ->get();

        return view('distributor.index', compact('distributor'));
    }

    public function create()
    {
        return view('distributor.form', ['distributor' => null]);
    }

    public function store(Request $request)
    {
        DB::table('distributor')->insert(
            $this->validasi($request) + ['status_aktif' => 1]
        );

        return redirect()->route('distributor.index')
            ->with('success', 'Distributor berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $distributor = DB::table('distributor')
            ->where('id_distributor', (int) $id)
            ->first();

        abort_if(!$distributor, 404);

        return view('distributor.form', compact('distributor'));
    }

    public function update(Request $request, $id)
    {
        abort_if(
            !DB::table('distributor')->where('id_distributor', (int) $id)->exists(),
            404
        );

        DB::table('distributor')
            ->where('id_distributor', (int) $id)
            ->update($this->validasi($request));

        return redirect()->route('distributor.index')
            ->with('success', 'Data distributor berhasil diperbarui.');
    }

    public function toggle($id)
    {
        $d = DB::table('distributor')
            ->where('id_distributor', (int) $id)
            ->first();

        abort_if(!$d, 404);

        DB::table('distributor')
            ->where('id_distributor', $d->id_distributor)
            ->update(['status_aktif' => $d->status_aktif ? 0 : 1]);

        return back()->with(
            'success',
            $d->nama_distributor . ($d->status_aktif ? ' dinonaktifkan.' : ' diaktifkan.')
        );
    }

    public function destroy($id)
    {
        $id = (int) $id;
        $distributor = DB::table('distributor')->where('id_distributor', $id)->first();
        abort_if(!$distributor, 404);

        // FK barang_masuk perlu ON DELETE SET NULL (lihat patch SQL) agar
        // riwayat pembelian tetap tersimpan saat master distributor dihapus.
        DB::table('distributor')->where('id_distributor', $id)->delete();

        return redirect()->route('distributor.index')
            ->with('success', 'Distributor berhasil dihapus dari database.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_distributor' => 'required|string|max:100',
            'kontak'           => 'nullable|string|max:50',
            'alamat'           => 'nullable|string|max:255',
            'link'             => ['nullable', 'string', 'max:500', 'url:http,https'],
            'catatan'          => 'nullable|string|max:255',
        ], [
            'link.url' => 'Link harus berupa URL valid yang diawali http:// atau https://.',
            'link.max' => 'Link maksimal 500 karakter.',
        ]);
    }
}
