<?php

namespace App\Http\Middleware;

use Closure;  //Penunjuk jalan untuk meneruskan permintaan ke tahap berikutnya
use Illuminate\Http\Request; //Objek untuk membaca data permintaan yang masuk
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    
    public function handle(Request $request, Closure $next, string $role): Response 
    {
        if (!auth()->check() || auth()->user()->role !== $role) { //Apakah nilai kolom role milik pengguna yang sedang login tidak identik dengan 'admin'?
            abort(403, 'Unauthorized action.'); //menghentikan proses dan memunculkan halaman error
        }

        return $next($request);  //Jika lolos pemeriksaan, maka langsung ke halaman dashboard
    }
}
