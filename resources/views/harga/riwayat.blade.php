@extends('layouts.app')
@section('judul', 'Riwayat Harga')
@section('subjudul', $barang->nama_barang . ' (' . $barang->kode_barang . ')')
@section('aksi')
    <a href="{{ route('harga.index', ['cari' => $barang->kode_barang]) }}" class="btn btn-outline-secondary rounded-3">Kembali</a>
@endsection

@section('isi')
<div class="alert alert-info py-2 small">Harga jual sekarang: <b>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</b></div>
<div class="table-responsive">
    <table class="table small align-middle">
        <thead class="table-light"><tr><th>Waktu</th><th class="text-end">Harga Lama</th><th class="text-end">Harga Baru</th><th class="text-end">Selisih</th><th>Diubah Oleh</th></tr></thead>
        <tbody>
        @forelse($riwayat as $r)
            @php $selisih = $r->harga_baru - $r->harga_lama; @endphp
            <tr>
                <td>{{ date('d/m/Y H:i', strtotime($r->tanggal_ubah)) }}</td>
                <td class="text-end">Rp {{ number_format($r->harga_lama, 0, ',', '.') }}</td>
                <td class="text-end fw-bold">Rp {{ number_format($r->harga_baru, 0, ',', '.') }}</td>
                <td class="text-end {{ $selisih >= 0 ? 'text-danger' : 'text-success' }}">{{ $selisih >= 0 ? '+' : '-' }}Rp {{ number_format(abs($selisih), 0, ',', '.') }}</td>
                <td>{{ $r->nama_lengkap ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-5">Belum ada perubahan harga untuk barang ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
