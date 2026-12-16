<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__)) //inisialisasi konfigurasi aplikasi dan menetapkan folder induk proyek
    ->withRouting( //Mendaftarkan seluruh peta jalur rute yang digunakan
        web: __DIR__.'/../routes/web.php', //arahkan permintaan browser standar ke file routes/web.php
        commands: __DIR__.'/../routes/console.php', //perintah terminal Artisan ke file routes/console.php
        health: '/up', //untuk mengecek apakah server aplikasi dalam kondisi aktif berjalan
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([ //Mendaftarkan nama panggilan singkat (alias) 'role' agar merujuk langsung ke class
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void { //kustomisasi tampilan pesan error
        
    })->create(); //membangun dan menjalankan instansi aplikasi
