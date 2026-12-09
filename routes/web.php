<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create'
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store'
    ])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ])->name('logout');

    Route::view('/', 'dashboard')->name('dashboard');


    Route::get('/modul/{slug}', function (string $slug) {
        $modules = config('ipos');

        abort_unless(isset($modules[$slug]), 404);

        return view('module', [
            'module' => $modules[$slug],
        ]);

    })->middleware('module.permission:route,view')
        ->name('module.show');



    Route::view('/master-barang', 'master-barang')
        ->middleware('module.permission:master-item,view')
        ->name('master-barang.index');
});
