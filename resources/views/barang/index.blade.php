@extends('layouts.app')
@section('judul', 'Data Barang')
@section('subjudul', count($barang) . ' barang ditampilkan')
@section('aksi')
    <a href="{{ route('barang.create') }}" class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
@endsection

@section('isi')
<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
        <input type="text" name="cari" class="form-control rounded-3" placeholder="Cari nama, kode, atau merek..." value="{{ $cari }}">
    </div>
    <div class="col-6 col-md-3">
        <select name="kategori" class="form-select rounded-3">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $namaKategori)
                <option value="{{ $namaKategori }}" @selected($kategoriDipilih === $namaKategori)>{{ $namaKategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="status" class="form-select rounded-3">
            <option value="semua" @selected($status === 'semua')>Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <div class="col-12 col-md-2 d-grid"><button class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-search"></i> Cari</button></div>
    @if($cari !== '' || $kategoriDipilih !== '' || $status !== 'semua')
        <div class="col-12"><a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">Reset Pencarian</a></div>
    @endif
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle small">
        <thead class="table-light">
            <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th class="text-end">Stok</th><th class="text-end">Harga Jual</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($barang as $b)
            <tr class="{{ $b->status_aktif ? '' : 'text-muted' }}">
                <td>{{ $b->kode_barang }}</td>
                <td>
                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                    <div class="text-muted" style="font-size:.75rem">
                        {{ $b->merek ? 'Merek: '.$b->merek.' · ' : '' }}{{ $b->variasi ? 'Variasi: '.$b->variasi.' · ' : '' }}Satuan: {{ $b->satuan }}
                    </div>
                </td>
                <td>{{ $b->kategori }}</td>
                <td class="text-end">
                    <span class="badge {{ $b->stok_akhir <= $b->stok_minimum ? 'bg-danger' : 'bg-success' }}">{{ $b->stok_akhir }}</span>
                    <div class="text-muted" style="font-size:.7rem">min {{ $b->stok_minimum }}</div>
                </td>
                <td class="text-end">
                    @if($b->harga_jual > 0)
                        Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                    @else
                        <a href="{{ route('harga.index', ['cari' => $b->kode_barang]) }}" class="badge bg-warning text-dark text-decoration-none">Harga belum diisi</a>
                    @endif
                </td>
                <td><span class="badge {{ $b->status_aktif ? 'bg-info' : 'bg-secondary' }}">{{ $b->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('barang.edit', $b->id_barang) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-pencil"></i> Ubah</a>
                    <form method="POST" action="{{ route('barang.toggle', $b->id_barang) }}" class="d-inline"
                          onsubmit="return confirm('{{ $b->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }} barang ini?')">
                        @csrf
                        <button class="btn btn-sm {{ $b->status_aktif ? 'btn-outline-danger' : 'btn-outline-success' }}">
                            {{ $b->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-5">Barang tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
