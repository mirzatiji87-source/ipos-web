<?php

/*
 * Menghubungkan menu pada config/ipos.php dengan halaman yang sudah
 * dibuat. Kuncinya: "slug-modul|Nama Menu".
 *
 * Menu yang belum tercantum di sini tetap tampil sebagai kerangka.
 * Setiap modul baru cukup menambahkan satu baris di sini.
 */

return [

    'master-data|Master Item / Barang' => [
        'route' => 'master-barang.index',
        'permission' => 'master-item',
    ],

    'master-data|Supplier' => [
        'route' => 'suppliers.index',
        'permission' => 'master-supplier',
    ],

    'master-data|Pelanggan' => [
        'route' => 'customers.index',
        'permission' => 'master-customer',
    ],

    'master-data|Satuan' => [
        'route' => 'units.index',
        'permission' => 'master-unit',
    ],

    'master-data|Jenis' => [
        'route' => 'categories.index',
        'permission' => 'master-category',
    ],

];
