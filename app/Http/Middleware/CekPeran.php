<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SesiLogin;
use Symfony\Component\HttpFoundation\Response;

/**
 * Proteksi akses berdasarkan peran + validasi sesi_login (NFR-01).
 * Pemakaian di route: ->middleware('peran:admin') atau 'peran:admin,kasir'
 */
class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $galat = SesiLogin::validasi();
        if ($galat !== null) {
            SesiLogin::bersihkan();
            return redirect()->route('login')->with('error', $galat);
        }

        if (!in_array(SesiLogin::peran(), $peran, true)) {
            return redirect()->route(SesiLogin::ruteDashboard())
                ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
