@extends('layouts.app')
@section('judul', 'Cek Stok & Harga')
@section('subjudul', 'Hanya lihat — tanpa perlu ke gudang')

@section('isi')
<form method="GET" action="{{ route('stok-harga') }}" class="input-group mb-3">
    <input type="text" name="cari" class="form-control rounded-start-3" placeholder="Cari nama, kode, kategori, atau merek..." value="{{ $cari }}" autofocus>
    <button class="btn btn-info text-white fw-bold" type="submit"><i class="bi bi-search"></i></button>
    @if($cari !== '') <a href="{{ route('stok-harga') }}" class="btn btn-outline-secondary">Reset</a> @endif
</form>

@if(count($barang) === 0)
    <div class="alert alert-warning">Barang tidak ditemukan. Periksa kembali nama atau kode barang yang dicari.</div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light small"><tr><th>Barang</th><th>Kategori</th><th class="text-end">Harga Jual</th><th class="text-end">Stok</th></tr></thead>
        <tbody>
        @foreach($barang as $b)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                    <div class="text-muted small">{{ $b->kode_barang }}{{ $b->variasi ? ' · '.$b->variasi : '' }}</div>
                </td>
                <td class="small">{{ $b->kategori }}</td>
                <td class="text-end fw-bold text-info">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                <td class="text-end">
                    @if($b->stok_akhir <= 0) <span class="badge bg-danger">Habis</span>
                    @else <span class="fw-bold {{ $b->stok_akhir <= $b->stok_minimum ? 'text-warning' : 'text-success' }}">{{ $b->stok_akhir }}</span> <span class="small text-muted">{{ $b->satuan }}</span> @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
