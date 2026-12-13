<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\JurnalController;

// ---------- Umum (FR-01, FR-02) ----------
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin & Kasir ----------
Route::middleware('peran:admin,kasir')->group(function () {
    // Transaksi penjualan (FR-14), nota (FR-15), cek stok & harga (FR-16)
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/tambah', [TransaksiController::class, 'tambahItem'])->name('transaksi.tambah');
    Route::get('/transaksi/qty/{aksi}/{id}', [TransaksiController::class, 'ubahQty'])->name('transaksi.qty');
    Route::post('/transaksi/qty/{id}', [TransaksiController::class, 'updateQty'])->name('transaksi.qty.update');
    Route::post('/transaksi/bayar', [TransaksiController::class, 'prosesBayar'])->name('transaksi.bayar');
    Route::get('/transaksi/nota/{id}', [TransaksiController::class, 'nota'])->name('transaksi.nota');
    Route::post('/transaksi/nota/{id}/email', [TransaksiController::class, 'kirimNotaEmail'])->name('transaksi.nota.email');
    Route::get('/stok-harga', [TransaksiController::class, 'stokHarga'])->name('stok-harga');
});

// ---------- Kasir ----------
Route::get('/dashboard-kasir', [DashboardController::class, 'kasir'])
    ->middleware('peran:kasir')->name('dashboard.kasir');

// ---------- Administrator saja (NFR-01) ----------
Route::middleware('peran:admin')->group(function () {
    Route::get('/dashboard-admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

    // FR-04 Data barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/ubah', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::post('/barang/{id}/status', [BarangController::class, 'toggle'])->name('barang.toggle');

    // FR-05 Harga jual + riwayat
    Route::get('/harga', [HargaController::class, 'index'])->name('harga.index');
    Route::post('/harga/{id}', [HargaController::class, 'update'])->name('harga.update');
    Route::get('/harga/{id}/riwayat', [HargaController::class, 'riwayat'])->name('harga.riwayat');

    // FR-06 Distributor
    Route::get('/distributor', [DistributorController::class, 'index'])->name('distributor.index');
    Route::get('/distributor/tambah', [DistributorController::class, 'create'])->name('distributor.create');
    Route::post('/distributor', [DistributorController::class, 'store'])->name('distributor.store');
    Route::get('/distributor/{id}/ubah', [DistributorController::class, 'edit'])->name('distributor.edit');
    Route::put('/distributor/{id}', [DistributorController::class, 'update'])->name('distributor.update');
    Route::post('/distributor/{id}/status', [DistributorController::class, 'toggle'])->name('distributor.toggle');
    Route::delete('/distributor/{id}', [DistributorController::class, 'destroy'])->name('distributor.destroy');

    // FR-07 Barang masuk
    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk.index');
    Route::get('/barang-masuk/tambah', [BarangMasukController::class, 'create'])->name('barang-masuk.create');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
    Route::get('/barang-masuk/{id}', [BarangMasukController::class, 'show'])->name('barang-masuk.show');

    // FR-08 s/d FR-10 Stok
    Route::get('/stok/menipis', [StokController::class, 'menipis'])->name('stok.menipis');
    Route::get('/stok/pesan', [StokController::class, 'pesan'])->name('stok.pesan');
    Route::get('/stok/penyesuaian', [StokController::class, 'penyesuaian'])->name('stok.penyesuaian');
    Route::post('/stok/penyesuaian', [StokController::class, 'simpanPenyesuaian'])->name('stok.penyesuaian.simpan');
    Route::delete('/stok/penyesuaian/{id}', [StokController::class, 'hapusPenyesuaian'])->name('stok.penyesuaian.hapus');

    // FR-11, FR-12 Laporan
    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/pengeluaran', [LaporanController::class, 'pengeluaran'])->name('laporan.pengeluaran');

    // Jurnal umum & saldo akun
    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');

    // FR-13 Pengguna
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/tambah', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{id}/ubah', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::post('/pengguna/{id}/status', [PenggunaController::class, 'toggle'])->name('pengguna.toggle');
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
});
