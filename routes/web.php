
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');

Route::get('/modul/{slug}', function (string $slug) {

    $modules = config('ipos');

    abort_unless(isset($modules[$slug]), 404);

    return view('module', [
        'module' => $modules[$slug],
    ]);

})->name('module.show');

Route::view('/master-barang', 'master-barang')->name('master-barang.index');
