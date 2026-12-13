@extends('layouts.app')
@section('judul', 'Barang Masuk')
@section('subjudul', 'Pembelian / penerimaan barang dari distributor')
@section('aksi')
    <a href="{{ route('barang-masuk.create') }}" class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-plus-lg"></i> Catat Barang Masuk</a>
@endsection

@section('isi')
<form method="GET" class="d-flex gap-2 mb-3" style="max-width:360px">
    <input type="month" name="bulan" class="form-control rounded-3" value="{{ $bulan }}">
    <button class="btn btn-info text-white fw-bold"><i class="bi bi-search"></i></button>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle small" data-sortable>
        <thead class="table-light"><tr>
            <th data-sort="date">Tanggal <i class="bi bi-arrow-down-up sort-indicator"></i></th>
            <th data-sort="text">Distributor <i class="bi bi-arrow-down-up sort-indicator"></i></th>
            <th data-sort="text">No. Ref <i class="bi bi-arrow-down-up sort-indicator"></i></th>
            <th class="text-end" data-sort="number">Jenis <i class="bi bi-arrow-down-up sort-indicator"></i></th>
            <th class="text-end" data-sort="number">Total Qty <i class="bi bi-arrow-down-up sort-indicator"></i></th>
            <th class="text-end" data-sort="number">Total Biaya <i class="bi bi-arrow-down-up sort-indicator"></i></th>
            <th></th>
        </tr></thead>
        <tbody>
        @forelse($daftar as $d)
            <tr>
                <td data-sort-value="{{ $d->tanggal }}">{{ date('d/m/Y', strtotime($d->tanggal)) }}</td>
                <td class="fw-semibold">{{ $d->nama_distributor ?: 'Distributor dihapus' }}</td>
                <td>{{ $d->no_referensi ?: '-' }}</td>
                <td class="text-end" data-sort-value="{{ $d->jenis }}">{{ $d->jenis }}</td>
                <td class="text-end" data-sort-value="{{ $d->total_qty }}">{{ $d->total_qty }}</td>
                <td class="text-end fw-bold" data-sort-value="{{ $d->total_pembelian }}">Rp {{ number_format($d->total_pembelian, 0, ',', '.') }}</td>
                <td class="text-end"><a href="{{ route('barang-masuk.show', $d->id_barang_masuk) }}" class="btn btn-sm btn-outline-info">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-5">Belum ada barang masuk pada bulan ini.</td></tr>
        @endforelse
        </tbody>
        @if(count($daftar))
        <tfoot class="table-light"><tr><th colspan="5" class="text-end">Total bulan ini</th><th class="text-end">Rp {{ number_format($daftar->sum('total_pembelian'), 0, ',', '.') }}</th><th></th></tr></tfoot>
        @endif
    </table>
</div>
@endsection
