@extends('layouts.app')
@section('judul', 'Data Distributor')
@section('subjudul', 'Pemasok barang toko')
@section('aksi')
    <a href="{{ route('distributor.create') }}" class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-plus-lg"></i> Tambah Distributor</a>
@endsection

@section('isi')
<div class="table-responsive">
    <table class="table table-hover align-middle small">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Kontak</th>
                <th>Alamat</th>
                <th>Link Toko</th>
                <th>Catatan</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($distributor as $d)
            <tr class="{{ $d->status_aktif ? '' : 'text-muted' }}">
                <td class="fw-semibold">{{ $d->nama_distributor }}</td>
                <td>{{ $d->kontak ?: '—' }}</td>
                <td>{{ $d->alamat ?: '—' }}</td>
                <td>
                    @if($d->link)
                        <a href="{{ $d->link }}" target="_blank" rel="noopener noreferrer" class="link-info text-decoration-none fw-semibold" title="Buka toko online {{ $d->nama_distributor }}">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Buka Toko
                        </a>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>{{ $d->catatan ?: '—' }}</td>
                <td><span class="badge {{ $d->status_aktif ? 'bg-info' : 'bg-secondary' }}">{{ $d->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('distributor.edit', $d->id_distributor) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-pencil"></i> Ubah</a>
                    <form method="POST" action="{{ route('distributor.toggle', $d->id_distributor) }}" class="d-inline" onsubmit="return confirm('Ubah status distributor ini?')">
                        @csrf
                        <button class="btn btn-sm {{ $d->status_aktif ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $d->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-5">Belum ada distributor. Tambahkan dulu sebelum mencatat barang masuk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
