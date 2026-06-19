<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:info', function () {
    $this->info('CTE Visualisasi Data berjalan.');
})->purpose('Menampilkan info aplikasi');
