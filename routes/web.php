<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy',
    ])->name('logout');

    Route::view('/', 'dashboard')->name('dashboard');

    Route::get('/modul/{slug}', function (string $slug) {
        $modules = config('ipos');

        abort_unless(isset($modules[$slug]), 404);

        return view('module', [
            'module' => $modules[$slug],
        ]);
    })
        ->middleware('module.permission:route,view')
        ->name('module.show');

    // Master Barang
    Route::get('/master-barang', [
        ItemController::class,
        'index',
    ])
        ->middleware('module.permission:master-item,view')
        ->name('master-barang.index');

    Route::get('/master-barang/create', [
        ItemController::class,
        'create',
    ])
        ->middleware('module.permission:master-item,create')
        ->name('master-barang.create');

    Route::post('/master-barang', [
        ItemController::class,
        'store',
    ])
        ->middleware('module.permission:master-item,create')
        ->name('master-barang.store');

    Route::get('/master-barang/{item}/edit', [
        ItemController::class,
        'edit',
    ])
        ->whereNumber('item')
        ->middleware('module.permission:master-item,update')
        ->name('master-barang.edit');

    Route::put('/master-barang/{item}', [
        ItemController::class,
        'update',
    ])
        ->whereNumber('item')
        ->middleware('module.permission:master-item,update')
        ->name('master-barang.update');

    Route::delete('/master-barang/{item}', [
        ItemController::class,
        'destroy',
    ])
        ->whereNumber('item')
        ->middleware('module.permission:master-item,delete')
        ->name('master-barang.destroy');
    // Master Supplier
    Route::get('/suppliers', [
        SupplierController::class,
        'index',
    ])
        ->middleware('module.permission:master-supplier,view')
        ->name('suppliers.index');

    Route::get('/suppliers/create', [
        SupplierController::class,
        'create',
    ])
        ->middleware('module.permission:master-supplier,create')
        ->name('suppliers.create');

    Route::post('/suppliers', [
        SupplierController::class,
        'store',
    ])
        ->middleware('module.permission:master-supplier,create')
        ->name('suppliers.store');

    Route::get('/suppliers/{supplier}/edit', [
        SupplierController::class,
        'edit',
    ])
        ->whereNumber('supplier')
        ->middleware('module.permission:master-supplier,update')
        ->name('suppliers.edit');

    Route::put('/suppliers/{supplier}', [
        SupplierController::class,
        'update',
    ])
        ->whereNumber('supplier')
        ->middleware('module.permission:master-supplier,update')
        ->name('suppliers.update');

    Route::delete('/suppliers/{supplier}', [
        SupplierController::class,
        'destroy',
    ])
        ->whereNumber('supplier')
        ->middleware('module.permission:master-supplier,delete')
        ->name('suppliers.destroy');

    // Master sederhana: Jenis, Satuan, Pelanggan
    $crud = function (string $uri, string $name, string $controller, string $module): void {
        Route::get("/{$uri}", [$controller, 'index'])
            ->middleware("module.permission:{$module},view")
            ->name("{$name}.index");

        Route::get("/{$uri}/create", [$controller, 'create'])
            ->middleware("module.permission:{$module},create")
            ->name("{$name}.create");

        Route::post("/{$uri}", [$controller, 'store'])
            ->middleware("module.permission:{$module},create")
            ->name("{$name}.store");

        Route::get("/{$uri}/{id}/edit", [$controller, 'edit'])
            ->whereNumber('id')
            ->middleware("module.permission:{$module},update")
            ->name("{$name}.edit");

        Route::put("/{$uri}/{id}", [$controller, 'update'])
            ->whereNumber('id')
            ->middleware("module.permission:{$module},update")
            ->name("{$name}.update");

        Route::delete("/{$uri}/{id}", [$controller, 'destroy'])
            ->whereNumber('id')
            ->middleware("module.permission:{$module},delete")
            ->name("{$name}.destroy");
    };

    $crud('jenis', 'categories', CategoryController::class, 'master-category');
    $crud('satuan', 'units', UnitController::class, 'master-unit');
    $crud('pelanggan', 'customers', CustomerController::class, 'master-customer');
});
