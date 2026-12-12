@extends('layouts.app')
@section('judul', 'Jurnal Umum')
@section('subjudul', 'Dibuat otomatis dari penjualan dan barang masuk')

@section('isi')
<form method="GET" class="d-flex gap-2 mb-3" style="max-width:360px">
    <input type="month" name="bulan" class="form-control rounded-3" value="{{ $bulan }}">
    <button class="btn btn-info text-white fw-bold"><i class="bi bi-search"></i></button>
</form>

<h6 class="fw-bold text-info">Saldo Akun Periode {{ date('m/Y', strtotime($bulan . '-01')) }}</h6>
<div class="table-responsive mb-4">
    <table class="table table-sm small align-middle">
        <thead class="table-light"><tr><th>Kode</th><th>Akun</th><th>Jenis</th><th class="text-end">Saldo Awal</th><th class="text-end">Total Debit</th><th class="text-end">Total Kredit</th><th class="text-end">Saldo Akhir</th></tr></thead>
        <tbody>
        @foreach($saldo as $a)
            <tr>
                <td>{{ $a->kode }}</td><td class="fw-semibold">{{ $a->nama }}</td><td>{{ $a->jenis }}</td>
                <td class="text-end">{{ number_format($a->s->saldo_awal, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($a->s->total_debit, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($a->s->total_kredit, 0, ',', '.') }}</td>
                <td class="text-end fw-bold">Rp {{ number_format($a->s->saldo_akhir, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<h6 class="fw-bold text-info">Daftar Jurnal</h6>
@if(count($jurnal) === 0)
    <div class="alert alert-secondary">Belum ada jurnal pada bulan ini.</div>
@else
<div class="table-responsive">
    <table class="table table-sm small align-middle">
        <thead class="table-light"><tr><th>Tanggal</th><th>Keterangan / Akun</th><th class="text-end">Debit</th><th class="text-end">Kredit</th></tr></thead>
        <tbody>
        @foreach($jurnal as $j)
            <tr class="table-light"><td>{{ date('d/m/Y', strtotime($j->tanggal)) }}</td><td colspan="3" class="fw-semibold">{{ $j->keterangan }}</td></tr>
            @foreach($baris[$j->id_jurnal] ?? [] as $b)
                <tr>
                    <td></td>
                    <td class="{{ $b->kredit > 0 ? 'ps-4' : '' }}">{{ $b->kode_akun }} {{ $b->nama_akun }}@if($b->nama_barang) <span class="text-muted">· {{ $b->nama_barang }}</span>@endif</td>
                    <td class="text-end">{{ $b->debit > 0 ? number_format($b->debit, 0, ',', '.') : '' }}</td>
                    <td class="text-end">{{ $b->kredit > 0 ? number_format($b->kredit, 0, ',', '.') : '' }}</td>
                </tr>
            @endforeach
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
