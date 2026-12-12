<?php

return [

    'master-data|Data Item Baru' => [
        'route' => 'master-barang.create',
        'permission' => 'master-item',
        'action' => 'create',
    ],

    'master-data|Daftar Item' => [
        'route' => 'master-barang.index',
        'permission' => 'master-item',
    ],

    'master-data|Daftar Supplier' => [
        'route' => 'suppliers.index',
        'permission' => 'master-supplier',
    ],

    'master-data|Daftar Pelanggan' => [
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

    'master-data|Bank' => [
        'route' => 'banks.index',
        'permission' => 'master-bank',
    ],
    'master-data|Merk' => [
        'route' => 'brands.index',
        'permission' => 'master-brand',
    ],
    'master-data|Depart/Gudang' => [
        'route' => 'department-warehouses.index',
        'permission' => 'master-department-warehouse',
    ],
    'master-data|E-Money' => [
        'route' => 'e-money.index',
        'permission' => 'master-e-money',
    ],
    'master-data|Sandi' => [
        'route' => 'sandis.index',
        'permission' => 'master-sandi',
    ],
    'master-data|Daftar Sales' => [
        'route' => 'sales.index',
        'permission' => 'master-sales',
    ],
    'master-data|Grup Pelanggan' => [
        'route' => 'customer-groups.index',
        'permission' => 'master-customer-group',
    ],
    'master-data|Point Pelanggan' => [
        'route' => 'point-settings.index',
        'permission' => 'master-point',
    ],
    'master-data|Wilayah' => [
        'route' => 'regions.index',
        'permission' => 'master-region',
    ],

    'master-data|Sub Wilayah' => [
        'route' => 'sub-regions.index',
        'permission' => 'master-sub-region',
    ],
    'master-data|Kartu Stok' => [
        'route' => 'stock-card.index',
        'permission' => 'master-stock-card',
    ],
    'master-data|Barcode' => [
        'route' => 'barcode.index',
        'permission' => 'master-barcode',
    ],
    'master-data|Datasheet Penjualan Item' => [
        'route' => 'item-price-sheet.index',
        'permission' => 'master-item',
    ],
    'master-data|Disk Periode' => [
        'route' => 'discount-periods.index',
        'permission' => 'master-discount-period',
    ],

];
