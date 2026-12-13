@extends('layouts.app')
@section('judul', 'Barang yang Perlu Dipesan')
@section('subjudul', 'Harga beli terakhir tiap distributor, termurah ditandai')

@section('isi')
@if(count($barang) === 0)
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> Tidak ada barang yang perlu dipesan saat ini.</div>
@else
<div class="small text-muted mb-2">{{ count($barang) }} barang perlu dipesan. Perbandingan harga diambil dari riwayat menu <a href="{{ route('barang-masuk.index') }}">Barang Masuk</a>.</div>
<div class="table-responsive">
    <table class="table align-middle small">
        <thead class="table-light"><tr><th>Barang</th><th class="text-end">Stok / Min</th><th class="text-end">Saran Pesan</th><th>Harga Beli Terakhir per Distributor</th></tr></thead>
        <tbody>
        @foreach($barang as $b)
            @php
                $list = $tawaran[$b->id_barang] ?? [];
                $saran = max(($b->stok_minimum * 2) - $b->stok_akhir, 1);
            @endphp
            <tr>
                <td>
                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $b->kode_barang }}</div>
                </td>
                <td class="text-end">
                    <span class="badge {{ $b->stok_akhir <= 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $b->stok_akhir }}</span> / {{ $b->stok_minimum }}
                </td>
                <td class="text-end fw-bold">{{ $saran }} {{ $b->satuan }}</td>
                <td>
                    @forelse($list as $i => $t)
                        <div class="{{ $i === 0 ? 'fw-bold text-success' : 'text-muted' }}">
                            @if($i === 0) <i class="bi bi-star-fill"></i> @endif
                            {{ $t->nama_distributor ?: 'Distributor dihapus' }}: Rp {{ number_format($t->harga_beli, 0, ',', '.') }}
                            <span style="font-size:.7rem">({{ date('d/m/y', strtotime($t->tanggal)) }})</span>
                            @if($i === 0 && count($list) > 1) <span class="badge bg-success">Termurah</span> @endif
                        </div>
                    @empty
                        <span class="text-muted">Belum ada riwayat pembelian</span>
                    @endforelse
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="form-text">Saran pesan = 2 &times; stok minimum &minus; stok saat ini (patokan awal, bisa disesuaikan pemilik toko).</div>
@endif
@endsection
