
@extends('layouts.app')

@section('title', 'Master Barang | iPos Web')
@section('breadcrumb', 'Master Data / Barang')
@section('page_heading', 'Master Data Barang')

@section('content')

    <style>
        .item-page {
            color: #334155;
        }

        .item-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }

        .item-heading p {
            color: #8291a3;
            font-size: 13px;
            margin-top: 5px;
        }

        .primary-btn,
        .secondary-btn,
        .danger-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 0;
            border-radius: 7px;
            padding: 10px 14px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .primary-btn {
            background: #2563eb;
            color: white;
        }

        .primary-btn:hover {
            background: #1d4ed8;
        }

        .secondary-btn {
            background: #eef2f7;
            color: #334155;
        }

        .danger-btn {
            background: #fff1f2;
            color: #be123c;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat,
        .panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
        }

        .stat {
            padding: 18px;
        }

        .stat small {
            color: #8291a3;
            font-size: 11px;
        }

        .stat strong {
            display: block;
            margin-top: 8px;
            font-size: 23px;
        }

        .panel {
            overflow: hidden;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .filter-form {
            display: flex;
            flex: 1;
            flex-wrap: wrap;
            gap: 9px;
        }

        .filter-form input,
        .filter-form select {
            min-height: 39px;
            min-width: 0;
            padding: 9px 11px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            background: white;
            font: inherit;
            font-size: 12px;
        }

        .filter-form input {
            width: 260px;
            max-width: 100%;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 13px;
            background: #f8fafc;
            color: #718096;
            font-size: 10px;
            white-space: nowrap;
        }

        td {
            padding: 13px;
            border-top: 1px solid #edf0f4;
            font-size: 12px;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        .item-code {
            color: #94a3b8;
            font-size: 10px;
            margin-top: 4px;
        }

        .item-name {
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .actions a,
        .actions button {
            font-size: 11px;
        }

        .alert {
            margin-bottom: 16px;
            padding: 12px 15px;
            border-radius: 7px;
            font-size: 12px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
        }

        .empty-state {
            padding: 45px 15px;
            color: #8291a3;
            text-align: center;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 15px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 12px;
        }

        .pagination-links {
            display: flex;
            gap: 7px;
        }

        .pagination-links a,
        .pagination-links span {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            text-decoration: none;
            color: #334155;
        }

        .pagination-links .disabled {
            opacity: .4;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .item-heading {
                align-items: stretch;
            }

            .item-heading .primary-btn {
                width: 100%;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-form input,
            .filter-form select,
            .filter-form button,
            .filter-form a {
                width: 100%;
            }

            .pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="item-page">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                Ada data yang belum valid. Silakan periksa kembali form.
            </div>
        @endif

        <div class="item-heading">
            <div>
                <p>Kelola data barang dan informasi harga toko.</p>
            </div>

            @if(auth()->user()->hasPermission('master-item', 'create'))
                <a href="{{ route('master-barang.create') }}" class="primary-btn">
                    + Tambah Barang
                </a>
            @endif
        </div>

        <div class="stats">
            <div class="stat">
                <small>Total Barang</small>
                <strong>{{ number_format($totalItems) }}</strong>
            </div>

            <div class="stat">
                <small>Masih Dijual</small>
                <strong>{{ number_format($saleableItems) }}</strong>
            </div>

            <div class="stat">
                <small>Tidak Dijual</small>
                <strong>{{ number_format($inactiveItems) }}</strong>
            </div>
        </div>

        <div class="panel">

            <div class="toolbar">
                <form method="GET"
                    action="{{ route('master-barang.index') }}"
                    class="filter-form">

                    <input
                        type="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Cari kode, nama, atau barcode..."
                    >

                    <select name="category">
                        <option value="">Semua Jenis</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category }}"
                                @selected(($filters['category'] ?? '') === $category)
                            >
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="primary-btn">
                        Cari
                    </button>

                    <a href="{{ route('master-barang.index') }}" class="secondary-btn">
                        Reset
                    </a>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE / NAMA ITEM</th>
                            <th>TIPE</th>
                            <th>JENIS</th>
                            <th>MEREK</th>
                            <th>SATUAN</th>
                            <th>HARGA POKOK</th>
                            <th>HARGA JUAL</th>
                            <th>STOK MINIMUM</th>
                            <th>STATUS JUAL</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td>{{ $items->firstItem() + $index }}</td>

                                <td>
                                    <div class="item-name">{{ $item->name }}</div>
                                    <div class="item-code">{{ $item->code }}</div>
                                </td>

                                <td>{{ $item->item_type }}</td>
                                <td>{{ $item->category ?: '-' }}</td>
                                <td>{{ $item->brand ?: '-' }}</td>
                                <td>{{ $item->base_unit }}</td>

                                <td>
                                    {{ $item->currency }}
                                    {{ number_format((float) $item->cost_price, 2, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->currency }}
                                    {{ number_format((float) $item->selling_price, 2, ',', '.') }}
                                </td>

                                @php
                                    $minStockDisplay = number_format(
                                        (float) $item->min_stock,
                                        3,
                                        ',',
                                        '.'
                                    );

                                    $minStockDisplay = rtrim(
                                        rtrim($minStockDisplay, '0'),
                                        ','
                                    );
                                @endphp

                                <td>{{ $minStockDisplay }}</td>

                                <td>
                                    @if($item->is_for_sale)
                                        <span class="status status-active">
                                            Dijual
                                        </span>
                                    @else
                                        <span class="status status-inactive">
                                            Tidak Dijual
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="actions">
                                        @if(auth()->user()->hasPermission('master-item', 'update'))
                                            <a
                                                href="{{ route('master-barang.edit', $item) }}"
                                                class="secondary-btn"
                                            >
                                                Edit
                                            </a>
                                        @endif

                                        @if(auth()->user()->hasPermission('master-item', 'delete'))
                                            <form
                                                method="POST"
                                                action="{{ route('master-barang.destroy', $item) }}"
                                                onsubmit="return confirm('Hapus barang ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="danger-btn">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11">
                                    <div class="empty-state">
                                        Belum ada data barang. Tambahkan barang pertama.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="pagination">
                    <span>
                        Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
                        · Total {{ $items->total() }} barang
                    </span>

                    <div class="pagination-links">
                        @if($items->onFirstPage())
                            <span class="disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $items->previousPageUrl() }}">
                                Sebelumnya
                            </a>
                        @endif

                        @if($items->hasMorePages())
                            <a href="{{ $items->nextPageUrl() }}">
                                Berikutnya
                            </a>
                        @else
                            <span class="disabled">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

@endsection
