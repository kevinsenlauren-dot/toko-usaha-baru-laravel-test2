@extends('layouts.app')
@section('judul', 'Laporan Pengeluaran Bulanan')
@section('subjudul', 'Pembelian barang dari distributor · ' . $judulPeriode)

@section('isi')
<form method="GET" class="d-flex gap-2 mb-3" style="max-width:360px">
    <input type="month" name="bulan" class="form-control rounded-3" value="{{ $bulan }}">
    <button class="btn btn-info text-white fw-bold"><i class="bi bi-search"></i></button>
</form>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4"><div class="bg-danger text-white rounded-4 p-3"><div class="small fw-bold">TOTAL PENGELUARAN <span class="fw-normal opacity-75">(saldo akhir beban pembelian)</span></div><div class="fs-3 fw-bold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div></div></div>
    <div class="col-6 col-md-4"><div class="card rounded-4 h-100"><div class="card-body p-3"><div class="small fw-bold text-info">PEMASUKAN (PENJUALAN)</div><div class="fs-4 fw-bold text-info">Rp {{ number_format($pemasukan, 0, ',', '.') }}</div></div></div></div>
    <div class="col-6 col-md-4">
        @php $selisih = $pemasukan - $totalPengeluaran; @endphp
        <div class="card rounded-4 h-100"><div class="card-body p-3"><div class="small fw-bold text-muted">SELISIH KAS BULAN INI</div>
            <div class="fs-4 fw-bold {{ $selisih >= 0 ? 'text-success' : 'text-danger' }}">{{ $selisih < 0 ? '-' : '' }}Rp {{ number_format(abs($selisih), 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size:.7rem">Pemasukan &minus; pengeluaran pembelian (bukan laba bersih)</div></div></div>
    </div>
</div>

@if(count($pembelian) === 0)
    <div class="alert alert-secondary">Belum ada pembelian barang pada bulan ini.</div>
@else
<div class="row g-4">
    <div class="col-12 col-lg-7">
        <h6 class="fw-bold text-info">Daftar Pembelian</h6>
        <div class="table-responsive">
            <table class="table table-sm small align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Distributor</th><th>No. Ref</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>
                @foreach($pembelian as $p)
                    <tr>
                        <td>{{ date('d/m/Y', strtotime($p->tanggal)) }}</td>
                        <td class="fw-semibold">{{ $p->nama_distributor ?: 'Distributor dihapus' }}</td>
                        <td>{{ $p->no_referensi ?: '-' }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($p->total_pembelian, 0, ',', '.') }}</td>
                        <td class="text-end"><a href="{{ route('barang-masuk.show', $p->id_barang_masuk) }}" class="btn btn-sm btn-outline-info py-0">Detail</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <h6 class="fw-bold text-info">Per Distributor</h6>
        <table class="table table-sm small">
            <tbody>
            @foreach($perDistributor as $nama => $d)
                <tr><td>{{ $nama }} <span class="text-muted">({{ $d->jumlah }}x)</span></td><td class="text-end fw-bold">Rp {{ number_format($d->total, 0, ',', '.') }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <h6 class="fw-bold text-info mt-3">Per Barang</h6>
        <table class="table table-sm small">
            <tbody>
            @foreach($perBarang as $b)
                <tr><td>{{ $b->nama_barang }} <span class="text-muted">({{ $b->qty }} {{ $b->satuan }})</span></td><td class="text-end">Rp {{ number_format($b->biaya, 0, ',', '.') }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
