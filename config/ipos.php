<?php

return [

    'master-data' => [
        'title' => 'Master Data',
        'description' => 'Pengelolaan data utama perusahaan.',
        'items' => [
            'Master Item / Barang',
            'Supplier',
            'Pelanggan dan Grup Pelanggan',
            'Sales',
            'Satuan dan Jenis',
            'Bank dan Gudang',
            'Multi Satuan',
            'Multi Harga Jual',
            'Barcode',
            'Point Pelanggan',
            'Kartu Stok',
        ],
    ],

    'pembelian' => [
        'title' => 'Pembelian',
        'description' => 'Pengelolaan transaksi pembelian.',
        'items' => [
            'Pesanan Barang / Purchase Order',
            'Pembayaran DP Pesanan',
            'Pembelian',
            'Retur Pembelian',
            'History Harga Beli',
            'Pembayaran Hutang',
        ],
    ],

    'penjualan' => [
        'title' => 'Penjualan',
        'description' => 'Pengelolaan transaksi penjualan dan kasir.',
        'items' => [
            'Pesanan Penjualan',
            'Pembayaran DP Pesanan',
            'Penjualan Back Office',
            'Kasir / Point Of Sale',
            'History Harga Jual',
            'Retur Penjualan',
            'Pembayaran Piutang',
        ],
    ],

    'persediaan' => [
        'title' => 'Persediaan',
        'description' => 'Pengelolaan stok dan mutasi barang.',
        'items' => [
            'Item Masuk',
            'Item Keluar',
            'Opname Stok',
            'Transfer Gudang',
            'Saldo Awal Item',
            'Stok Minimum',
            'Kontrol Mutasi Barang',
        ],
    ],

    'akuntansi' => [
        'title' => 'Akuntansi',
        'description' => 'Pengelolaan keuangan perusahaan.',
        'items' => [
            'Daftar Akun Perkiraan',
            'Kas Masuk',
            'Kas Keluar',
            'Transfer Kas',
            'Jurnal',
            'Saldo Awal Perkiraan',
            'Saldo Awal Hutang Piutang',
            'Setting Perkiraan',
        ],
    ],

    'proses-data' => [
        'title' => 'Proses Data',
        'description' => 'Pengolahan data periode akuntansi.',
        'items' => [
            'Proses Bulanan',
            'Proses Tahunan',
        ],
    ],

    'laporan' => [
        'title' => 'Laporan',
        'description' => 'Informasi dan laporan perusahaan.',
        'items' => [
            'Laporan Master Data',
            'Laporan Pembelian',
            'Laporan Penjualan',
            'Laporan Hutang Piutang',
            'Laporan Persediaan',
            'Laporan Kas',
            'Laporan Jurnal',
            'Buku Besar',
            'Neraca Saldo',
            'Neraca Lajur',
            'Neraca Perusahaan',
            'Laba Rugi',
        ],
    ],

    'pengaturan' => [
        'title' => 'Pengaturan',
        'description' => 'Konfigurasi dan administrasi sistem.',
        'items' => [
            'Data User',
            'Multi Akses User',
            'Data Perusahaan',
            'Pengaturan Umum',
            'Nomor Transaksi',
            'Mini Printer',
            'Customer Display',
            'Tema',
            'Import Excel',
            'Backup Database',
            'Restore Database',
            'Pengaturan Database',
        ],
    ],

];
