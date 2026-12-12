@extends('layouts.app')
@section('judul', 'Pengelolaan Pengguna')
@section('subjudul', 'Akun Administrator dan Kasir')
@section('aksi')
    <a href="{{ route('pengguna.create') }}" class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
@endsection

@section('isi')
<div class="table-responsive">
    <table class="table table-hover align-middle small">
        <thead class="table-light"><tr><th>ID</th><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @foreach($pengguna as $p)
            @php $saya = \App\Models\SesiLogin::adalahPengguna((int) $p->id_pengguna); @endphp
            @php $superAdmin = (int) $p->id_pengguna === 1; @endphp
            <tr class="{{ $p->status_aktif ? '' : 'text-muted' }}">
                <td class="fw-bold text-nowrap">{{ $superAdmin ? 'ID-01' : 'ID-' . str_pad($p->id_pengguna, 2, '0', STR_PAD_LEFT) }}</td>
                <td class="fw-semibold">{{ $p->nama_lengkap }} @if($saya)<span class="badge bg-secondary">Anda</span>@endif @if($superAdmin)<span class="badge bg-primary">Super Admin</span>@endif</td>
                <td>{{ $p->username }}</td>
                <td>{{ $p->email }}</td>
                <td><span class="badge {{ $p->peran === 'admin' ? 'bg-info' : 'bg-secondary' }}">{{ ucfirst($p->peran) }}</span></td>
                <td><span class="badge {{ $p->status_aktif ? 'bg-success' : 'bg-secondary' }}">{{ $p->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('pengguna.edit', $p->id_pengguna) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-pencil"></i> Ubah</a>
                    @if(!$saya && !$superAdmin)
                        <form method="POST" action="{{ route('pengguna.toggle', $p->id_pengguna) }}" class="d-inline" onsubmit="return confirm('Ubah status akun ini?')">
                            @csrf
                            <button class="btn btn-sm {{ $p->status_aktif ? 'btn-outline-warning' : 'btn-outline-success' }}">{{ $p->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('pengguna.destroy', $p->id_pengguna) }}" class="d-inline" onsubmit="return confirm('Hapus akun ini secara permanen?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    @elseif($superAdmin)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-shield-lock-fill"></i> Owner Toko</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="form-text">ID-01 adalah Super Administrator permanen: tidak dapat dinonaktifkan atau dihapus. Akun yang sudah punya riwayat transaksi juga tidak dapat dihapus; gunakan Nonaktifkan agar riwayat tetap utuh.</div>
@endsection
