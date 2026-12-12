@extends('layouts.app')
@section('judul', $pengguna ? 'Ubah Pengguna' : 'Tambah Pengguna')
@php $superAdmin = $pengguna && (int) $pengguna->id_pengguna === 1; @endphp

@section('isi')
<form method="POST" action="{{ $pengguna ? route('pengguna.update', $pengguna->id_pengguna) : route('pengguna.store') }}" class="row g-3" style="max-width: 640px" autocomplete="off">
    @csrf
    @if($pengguna) @method('PUT') @endif
    <div class="col-12">
        <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="nama_lengkap" class="form-control rounded-3" maxlength="100" required value="{{ old('nama_lengkap', $pengguna->nama_lengkap ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-bold">Username <span class="text-danger">*</span></label>
        <input type="text" name="username" class="form-control rounded-3" maxlength="50" required value="{{ old('username', $pengguna->username ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-bold">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control rounded-3" maxlength="100" required value="{{ old('email', $pengguna->email ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-bold">Kata Sandi {!! $pengguna ? '' : '<span class="text-danger">*</span>' !!}</label>
        <input type="password" name="password" class="form-control rounded-3" minlength="8" maxlength="100" {{ $pengguna ? '' : 'required' }} autocomplete="new-password">
        <div class="form-text">{{ $pengguna ? 'Kosongkan bila tidak ingin mengganti. ' : '' }}Minimal 8 karakter.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-bold">Peran <span class="text-danger">*</span></label>
        @if($superAdmin)
            <input type="hidden" name="peran" value="admin">
            <input type="text" class="form-control rounded-3" value="Super Administrator" disabled>
            <div class="form-text text-primary"><i class="bi bi-shield-lock-fill"></i> Peran akun ID-01 dikunci dan tidak dapat diubah.</div>
        @else
            <select name="peran" class="form-select rounded-3" required>
                <option value="kasir" @selected(old('peran', $pengguna->peran ?? 'kasir') === 'kasir')>Kasir</option>
                <option value="admin" @selected(old('peran', $pengguna->peran ?? '') === 'admin')>Administrator</option>
            </select>
        @endif
    </div>
    <div class="col-12 d-flex gap-2">
        <button class="btn btn-info text-white fw-bold rounded-3 px-4"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
    </div>
</form>
@endsection
