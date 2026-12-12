@extends('layouts.app')
@section('judul', 'Laporan Penjualan & Pendapatan')
@section('subjudul', $judulPeriode)

@section('isi')
<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link {{ $mode === 'harian' ? 'active fw-bold' : '' }}" href="{{ route('laporan.penjualan', ['mode' => 'harian']) }}">Harian</a></li>
    <li class="nav-item"><a class="nav-link {{ $mode === 'bulanan' ? 'active fw-bold' : '' }}" href="{{ route('laporan.penjualan', ['mode' => 'bulanan']) }}">Bulanan</a></li>
</ul>

<form method="GET" class="d-flex gap-2 mb-3" style="max-width:360px">
    <input type="hidden" name="mode" value="{{ $mode }}">
    @if($mode === 'harian')
        <input type="date" name="tanggal" class="form-control rounded-3" value="{{ $tanggal }}">
    @else
        <input type="month" name="bulan" class="form-control rounded-3" value="{{ $bulan }}">
    @endif
    <button class="btn btn-info text-white fw-bold"><i class="bi bi-search"></i></button>
</form>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6"><div class="bg-info text-white rounded-4 p-3"><div class="small fw-bold">TOTAL PENDAPATAN <span class="fw-normal opacity-75">(saldo akhir pendapatan, dari jurnal)</span></div><div class="fs-3 fw-bold">Rp {{ number_format($ringkasan->pendapatan, 0, ',', '.') }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card rounded-4 h-100"><div class="card-body p-3"><div class="small fw-bold text-info">JUMLAH NOTA</div><div class="fs-3 fw-bold text-info">{{ $ringkasan->jumlah_nota }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card rounded-4 h-100"><div class="card-body p-3"><div class="small fw-bold text-info">ITEM TERJUAL</div><div class="fs-3 fw-bold text-info">{{ $ringkasan->total_item }}</div></div></div></div>
</div>

@if($ringkasan->jumlah_nota === 0)
    <div class="alert alert-secondary">Tidak ada transaksi penjualan pada periode ini.</div>
@else
<div class="row g-4">
    <div class="col-12 col-lg-6">
        @if($mode === 'bulanan')
            <h6 class="fw-bold text-info">Rekap per Hari</h6>
            <div class="table-responsive">
                <table class="table table-sm small align-middle">
                    <thead class="table-light"><tr><th>Tanggal</th><th class="text-end">Nota</th><th class="text-end">Item</th><th class="text-end">Pendapatan</th><th></th></tr></thead>
                    <tbody>
                    @foreach($perHari as $tgl => $h)
                        <tr>
                            <td>{{ date('d/m/Y', strtotime($tgl)) }}</td>
                            <td class="text-end">{{ $h->jumlah_nota }}</td>
                            <td class="text-end">{{ $h->total_item }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($h->pendapatan, 0, ',', '.') }}</td>
                            <td class="text-end"><a href="{{ route('laporan.penjualan', ['mode' => 'harian', 'tanggal' => $tgl]) }}" class="btn btn-sm btn-outline-info py-0">Rinci</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <h6 class="fw-bold text-info">Daftar Nota</h6>
            <div class="table-responsive">
                <table class="table table-sm small align-middle">
                    <thead class="table-light"><tr><th>No. Nota</th><th>Jam</th><th>Kasir</th><th class="text-end">Item</th><th class="text-end">Total</th><th></th></tr></thead>
                    <tbody>
                    @foreach($nota as $n)
                        <tr>
                            <td>{{ $n->no_nota }}</td>
                            <td>{{ date('H:i', strtotime($n->tanggal_transaksi)) }}</td>
                            <td>{{ $n->kasir ?? '-' }}</td>
                            <td class="text-end">{{ $n->total_item }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($n->total_harga, 0, ',', '.') }}</td>
                            <td class="text-end"><a href="{{ route('transaksi.nota', $n->id_transaksi) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0" title="Lihat / cetak nota"><i class="bi bi-printer"></i></a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="col-12 col-lg-6">
        <h6 class="fw-bold text-info">Penjualan per Barang</h6>
        <div class="table-responsive">
            <table class="table table-sm small align-middle">
                <thead class="table-light"><tr><th>Barang</th><th class="text-end">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
                <tbody>
                @foreach($perBarang as $p)
                    <tr><td class="fw-semibold">{{ $p->nama_barang }}</td><td class="text-end">{{ $p->qty }} {{ $p->satuan }}</td><td class="text-end">Rp {{ number_format($p->pendapatan, 0, ',', '.') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
