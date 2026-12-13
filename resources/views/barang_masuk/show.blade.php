@extends('layouts.app')
@section('judul', 'Detail Barang Masuk')
@section('subjudul', date('d/m/Y', strtotime($bm->tanggal)) . ' · ' . $bm->nama_distributor)
@section('aksi')
    <a href="{{ route('barang-masuk.index') }}" class="btn btn-outline-secondary rounded-3">Daftar Barang Masuk</a>
@endsection

@section('isi')
<div class="row g-2 mb-3 small">
    <div class="col-md-3"><span class="text-muted">Distributor</span><div class="fw-bold">{{ $bm->nama_distributor ?: 'Distributor dihapus' }}</div></div>
    <div class="col-md-3"><span class="text-muted">No. Referensi</span><div class="fw-bold">{{ $bm->no_referensi ?: '-' }}</div></div>
    <div class="col-md-3"><span class="text-muted">Dicatat oleh</span><div class="fw-bold">{{ $bm->nama_lengkap ?? '-' }}</div></div>
    <div class="col-md-3"><span class="text-muted">Catatan</span><div class="fw-bold">{{ $bm->catatan ?: '-' }}</div></div>
</div>
<div class="table-responsive">
    <table class="table small align-middle">
        <thead class="table-light"><tr><th>Kode</th><th>Barang</th><th class="text-end">Jumlah</th><th class="text-end">Harga Beli</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
        @foreach($detail as $d)
            <tr>
                <td>{{ $d->kode_barang }}</td><td class="fw-semibold">{{ $d->nama_barang }}</td>
                <td class="text-end">{{ $d->jumlah }} {{ $d->satuan }}</td>
                <td class="text-end">Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot class="table-light"><tr><th colspan="4" class="text-end">Total</th><th class="text-end">Rp {{ number_format($bm->total_pembelian, 0, ',', '.') }}</th></tr></tfoot>
    </table>
</div>
@endsection
