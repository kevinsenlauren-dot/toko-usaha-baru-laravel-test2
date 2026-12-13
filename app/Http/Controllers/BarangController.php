<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Mengelola data barang (FR-04 / UC-04)
class BarangController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari', ''));
        $status = $request->query('status', 'semua'); // semua | aktif | nonaktif
        $kategoriDipilih = trim((string) $request->query('kategori', ''));
        $kategoris = DB::table('barang')->whereNotNull('kategori')->where('kategori', '<>', '')
            ->distinct()->orderBy('kategori')->pluck('kategori');

        $q = DB::table('barang as b')
            ->leftJoin('detail_stok as ds', 'b.id_barang', '=', 'ds.id_barang')
            ->select('b.*', DB::raw('COALESCE(ds.stok_akhir, 0) AS stok_akhir'));

        if ($cari !== '') {
            $kw = "%$cari%";
            $q->where(function ($w) use ($kw) {
                $w->where('b.nama_barang', 'like', $kw)
                  ->orWhere('b.kode_barang', 'like', $kw)
                  ->orWhere('b.kategori', 'like', $kw)
                  ->orWhere('b.merek', 'like', $kw);
            });
        }
        if ($kategoriDipilih !== '') {
            $q->where('b.kategori', $kategoriDipilih);
        }
        if ($status === 'aktif') {
            $q->where('b.status_aktif', 1);
        } elseif ($status === 'nonaktif') {
            $q->where('b.status_aktif', 0);
        }

        $barang = $q->orderBy('b.nama_barang')->get();

        return view('barang.index', compact('barang', 'cari', 'status', 'kategoriDipilih', 'kategoris'));
    }

    public function create()
    {
        return view('barang.form', [
            'barang'   => null,
            'kategori' => $this->daftarKategori(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang'  => 'nullable|string|max:30|unique:barang,kode_barang',
            'nama_barang'  => 'required|string|max:120',
            'kategori'     => 'nullable|string|max:50',
            'merek'        => 'nullable|string|max:50',
            'variasi'      => 'nullable|string|max:50',
            'satuan'       => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:0',
            'harga_jual'   => 'required|numeric|min:0',
            'stok_awal'    => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($data) {
            $kode = $data['kode_barang'] ?: $this->kodeBerikutnya();
            $stokAwal = (int) ($data['stok_awal'] ?? 0);

            $id = DB::table('barang')->insertGetId([
                'kode_barang'  => $kode,
                'nama_barang'  => $data['nama_barang'],
                'kategori'     => $data['kategori'] ?? null,
                'merek'        => $data['merek'] ?? null,
                'variasi'      => $data['variasi'] ?? null,
                'satuan'       => $data['satuan'],
                'stok_minimum' => $data['stok_minimum'],
                'harga_jual'   => $data['harga_jual'],
                'status_aktif' => 1,
            ]);

            DB::table('detail_stok')->insert([
                'id_barang'    => $id,
                'periode'      => now()->toDateString(),
                'stok_awal'    => $stokAwal,
                'total_masuk'  => 0,
                'total_keluar' => 0,
                'stok_akhir'   => $stokAwal,
            ]);
        });

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = DB::table('barang')->where('id_barang', (int) $id)->first();
        abort_if(!$barang, 404);

        return view('barang.form', [
            'barang'   => $barang,
            'kategori' => $this->daftarKategori(),
        ]);
    }

    // Harga jual TIDAK diubah di sini; gunakan menu Harga Jual agar riwayat tercatat.
    public function update(Request $request, $id)
    {
        $id = (int) $id;
        abort_if(!DB::table('barang')->where('id_barang', $id)->exists(), 404);

        $data = $request->validate([
            'kode_barang'  => 'required|string|max:30|unique:barang,kode_barang,' . $id . ',id_barang',
            'nama_barang'  => 'required|string|max:120',
            'kategori'     => 'nullable|string|max:50',
            'merek'        => 'nullable|string|max:50',
            'variasi'      => 'nullable|string|max:50',
            'satuan'       => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        DB::table('barang')->where('id_barang', $id)->update($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    // Aktifkan / nonaktifkan barang
    public function toggle($id)
    {
        $barang = DB::table('barang')->where('id_barang', (int) $id)->first();
        abort_if(!$barang, 404);

        if (!$barang->status_aktif && (float) $barang->harga_jual <= 0) {
            return back()->with('error', "Harga jual {$barang->nama_barang} masih 0. Isi harga di menu Harga Jual sebelum diaktifkan.");
        }

        DB::table('barang')->where('id_barang', $barang->id_barang)
            ->update(['status_aktif' => $barang->status_aktif ? 0 : 1]);

        return back()->with('success', $barang->nama_barang . ($barang->status_aktif ? ' dinonaktifkan.' : ' diaktifkan.'));
    }

    private function daftarKategori()
    {
        return DB::table('barang')->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
    }

    private function kodeBerikutnya(): string
    {
        $maks = DB::table('barang')->where('kode_barang', 'like', 'BRG%')
            ->selectRaw('MAX(CAST(SUBSTRING(kode_barang, 4) AS UNSIGNED)) AS n')->value('n');

        return 'BRG' . str_pad(((int) $maks) + 1, 3, '0', STR_PAD_LEFT);
    }
}
