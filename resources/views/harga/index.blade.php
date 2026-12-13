@extends('layouts.app')
@section('judul', 'Harga Jual')
@section('subjudul', 'Harga baru otomatis dipakai pada transaksi berikutnya')

@section('isi')
<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-6">
        <input type="text" name="cari" class="form-control rounded-3" placeholder="Cari nama atau kode barang..." value="{{ $cari }}">
    </div>
    <div class="col-8 col-md-4">
        <select name="kategori" class="form-select rounded-3">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $namaKategori)
                <option value="{{ $namaKategori }}" @selected($kategoriDipilih === $namaKategori)>{{ $namaKategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-md-2 d-grid"><button class="btn btn-info text-white fw-bold"><i class="bi bi-search"></i> Cari</button></div>
    @if($cari !== '' || $kategoriDipilih !== '')
        <div class="col-12"><a href="{{ route('harga.index') }}" class="btn btn-sm btn-outline-secondary">Reset Pencarian</a></div>
    @endif
</form>

<div class="table-responsive">
    <table class="table align-middle small">
        <thead class="table-light">
            <tr><th>Barang</th><th class="text-end">Harga Saat Ini</th><th style="min-width:230px">Harga Baru (Rp)</th><th class="text-end">Riwayat</th></tr>
        </thead>
        <tbody>
        @forelse($barang as $b)
            <tr class="{{ $b->status_aktif ? '' : 'text-muted' }}">
                <td>
                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $b->kode_barang }} · {{ $b->satuan }}{{ $b->status_aktif ? '' : ' · Nonaktif' }}</div>
                </td>
                <td class="text-end fw-bold">
                    @if($b->harga_jual > 0) Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                    @else <span class="badge bg-warning text-dark">Belum diisi</span> @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('harga.update', $b->id_barang) }}" class="input-group input-group-sm">
                        @csrf
                        <input type="number" name="harga_jual" min="1" class="form-control" required placeholder="Harga baru">
                        <button class="btn btn-info text-white fw-bold">Simpan</button>
                    </form>
                </td>
                <td class="text-end"><a href="{{ route('harga.riwayat', $b->id_barang) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-5">Barang tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
