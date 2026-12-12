@extends('layouts.app')
@section('judul', 'Pemantauan Stok')
@section('subjudul', $semua ? 'Semua barang aktif' : 'Barang dengan stok sama dengan / di bawah batas minimum')
@section('aksi')
    @if($semua)
        <a href="{{ route('stok.menipis') }}" class="btn btn-outline-danger rounded-3">Hanya yang menipis</a>
    @else
        <a href="{{ route('stok.menipis', ['semua' => 1]) }}" class="btn btn-outline-secondary rounded-3">Lihat semua stok</a>
    @endif
    <a href="{{ route('stok.pesan') }}" class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-cart-plus"></i> Daftar Pesan</a>
@endsection

@section('isi')
@if(!$semua && count($barang) === 0)
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> Tidak ada barang dengan stok menipis.</div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle small">
        <thead class="table-light"><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th class="text-end">Stok</th><th class="text-end">Minimum</th><th>Kondisi</th></tr></thead>
        <tbody>
        @foreach($barang as $b)
            @php $habis = $b->stok_akhir <= 0; $tipis = $b->stok_akhir <= $b->stok_minimum; @endphp
            <tr>
                <td>{{ $b->kode_barang }}</td>
                <td class="fw-semibold">{{ $b->nama_barang }}</td>
                <td>{{ $b->kategori }}</td>
                <td class="text-end fw-bold">{{ $b->stok_akhir }} {{ $b->satuan }}</td>
                <td class="text-end">{{ $b->stok_minimum }}</td>
                <td>
                    @if($habis) <span class="badge bg-danger">Habis</span>
                    @elseif($tipis) <span class="badge bg-warning text-dark">Menipis</span>
                    @else <span class="badge bg-success">Aman</span> @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
