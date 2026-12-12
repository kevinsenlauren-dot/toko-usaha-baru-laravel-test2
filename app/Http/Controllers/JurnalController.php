<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\JurnalService;

// Jurnal umum & saldo akun (dasar laporan penjualan & pengeluaran)
class JurnalController extends Controller
{
    public function index(Request $request)
    {
        JurnalService::sinkron();

        $bulan = $request->query('bulan');
        if (!is_string($bulan) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $awal  = $bulan . '-01';
        $akhir = date('Y-m-t', strtotime($awal));

        $jurnal = DB::table('jurnal_umum')->whereBetween('tanggal', [$awal, $akhir])
            ->orderBy('tanggal')->orderBy('id_jurnal')->get();

        $baris = DB::table('detail_jurnal as dj')
            ->join('akun as a', 'dj.id_akun', '=', 'a.id_akun')
            ->leftJoin('barang as b', 'dj.id_barang', '=', 'b.id_barang')
            ->whereIn('dj.id_jurnal', $jurnal->pluck('id_jurnal')->all() ?: [0])
            ->orderBy('dj.id_detail_jurnal')
            ->select('dj.*', 'a.kode_akun', 'a.nama_akun', 'b.nama_barang')
            ->get()->groupBy('id_jurnal');

        $saldo = [];
        foreach ([JurnalService::KAS, JurnalService::PENDAPATAN, JurnalService::BEBAN] as $kode) {
            $akun = JurnalService::akun($kode);
            $saldo[] = (object) [
                'kode'  => $akun->kode_akun,
                'nama'  => $akun->nama_akun,
                'jenis' => $akun->jenis_akun,
                's'     => JurnalService::saldoPeriode($kode, $awal),
            ];
        }

        return view('jurnal.index', compact('bulan', 'jurnal', 'baris', 'saldo'));
    }
}
