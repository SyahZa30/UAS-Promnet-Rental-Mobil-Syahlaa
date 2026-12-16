<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote()); //contoh perintah bawaan php artisan inspire
})->purpose('Display an inspiring quote');
