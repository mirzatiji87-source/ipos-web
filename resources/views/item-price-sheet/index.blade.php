@extends('layouts.app')

@section('title', 'Datasheet Harga Jual Item | iPos Web')
@section('breadcrumb', 'Master Data / Datasheet Harga Jual Item')
@section('page_heading', 'Datasheet Harga Jual Item')

@section('content')

<style>
    .ds-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .ds-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        padding: 17px;
        min-width: 0;
    }

    .ds-title {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 14px;
    }

    .ds-modes {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 9px;
    }

    .ds-mode {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 11px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .ds-mode:has(input:checked) {
        background: #eff6ff;
        border-color: #2563eb;
        color: #1d4ed8;
    }

    .ds-mode input {
        accent-color: #2563eb;
    }

    .ds-filters {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1.2fr 1.2fr auto;
        gap: 10px;
        align-items: end;
        margin-top: 18px;
    }

    .ds-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .ds-field label {
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    .ds-field input,
    .ds-field select {
        width: 100%;
        min-width: 0;
        height: 37px;
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: white;
        color: #374151;
        font-size: 12px;
    }

    .ds-field input:focus,
    .ds-field select:focus {
        outline: none;
        border-color: #2563eb;
    }

    .ds-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .ds-primary {
        background: #2563eb;
        color: #fff;
    }

    .ds-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .ds-success {
        background: #15803d;
        color: white;
    }

    .ds-danger {
        background: #dc2626;
        color: white;
    }

    .ds-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 17px;
    }

    .ds-action-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ds-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 7px;
    }

    .ds-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: collapse;
        font-size: 11px;
    }

    .ds-table th {
        padding: 11px 10px;
        text-align: left;
        white-space: nowrap;
        color: #374151;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .ds-table td {
        padding: 9px 10px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        white-space: nowrap;
        vertical-align: middle;
    }

    .ds-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .ds-table input {
        width: 110px;
        height: 32px;
        padding: 6px 8px;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        font-size: 11px;
    }

    .ds-table input:focus {
        outline: none;
        border-color: #2563eb;
    }

    .ds-table .ds-quantity-input {
        width: 75px;
    }

    .ds-code {
        font-weight: 700;
        color: #1d4ed8 !important;
    }

    .ds-price {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .ds-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .ds-error {
        padding: 12px 14px;
        background: #fee2e2;
        border: 1px solid #fecaca;
        border-radius: 7px;
        color: #991b1b;
        font-size: 12px;
    }

    .ds-success-message {
        padding: 12px 14px;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        border-radius: 7px;
        color: #166534;
        font-size: 12px;
    }

    .ds-note {
        margin-top: 12px;
        padding: 11px 13px;
        border: 1px solid #bfdbfe;
        border-radius: 7px;
        color: #1e40af;
        background: #eff6ff;
        font-size: 11px;
        line-height: 1.7;
    }

    .ds-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
        font-size: 11px;
        color: #64748b;
    }

    .ds-pagination-links {
        display: flex;
        gap: 7px;
    }

    .ds-pagination-links a,
    .ds-pagination-links span {
        padding: 7px 11px;
        border: 1px solid #e5e7eb;
        border-radius: 5px;
        text-decoration: none;
        color: #475569;
    }

    .ds-import {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 9px;
    }

    .ds-import input[type="file"] {
        max-width: 260px;
        font-size: 11px;
    }

    .ds-muted {
        color: #94a3b8;
    }

    @media (max-width: 1000px) {
        .ds-modes {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .ds-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ds-filter-submit {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .ds-panel {
            padding: 12px;
        }

        .ds-modes {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ds-filters {
            grid-template-columns: 1fr;
        }

        .ds-filter-submit {
            grid-column: auto;
        }

        .ds-filter-submit button {
            width: 100%;
        }

        .ds-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .ds-action-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .ds-action-group .ds-btn {
            width: 100%;
        }

        .ds-import {
            display: grid;
            grid-template-columns: 1fr;
            width: 100%;
        }

        .ds-import input[type="file"] {
            max-width: 100%;
        }

        .ds-import button {
            width: 100%;
        }

        .ds-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media print {
        .ds-no-print {
            display: none !important;
        }

        .ds-table-wrap {
            overflow: visible;
        }

        .ds-table {
            min-width: 0;
            font-size: 8px;
        }

        .ds-table input {
            width: auto;
            border: none;
        }
    }
</style>

<div class="ds-page">

    @if(session('success'))
    <div class="ds-success-message">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="ds-error">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="ds-error">
        <strong>Periksa kembali:</strong>

        <ul style="padding-left: 18px; margin-top: 7px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- FILTER --}}
    <div class="ds-panel ds-no-print">

        <div class="ds-title">
            Datasheet Harga Jual Item
        </div>

        <form method="GET" action="{{ route('item-price-sheet.index') }}">

            <div class="ds-modes">

                @foreach($priceTypes as $key => $label)
                <label class="ds-mode">
                    <input
                        type="radio"
                        name="price_type"
                        value="{{ $key }}"
                        @checked($filters['price_type']===$key)
                        onchange="this.form.submit()">
                    {{ $label }}
                </label>
                @endforeach

            </div>

            <div class="ds-filters">

                <div class="ds-field">
                    <label for="keyword_1">Kata Kunci 1</label>

                    <input
                        id="keyword_1"
                        type="search"
                        name="keyword_1"
                        value="{{ $filters['keyword_1'] }}"
                        placeholder="Kode / Barcode / Nama Item">
                </div>

                <div class="ds-field">
                    <label for="keyword_2">Kata Kunci 2</label>

                    <input
                        id="keyword_2"
                        type="search"
                        name="keyword_2"
                        value="{{ $filters['keyword_2'] }}"
                        placeholder="Jenis / Satuan / Rak">
                </div>

                <div class="ds-field">
                    <label for="brand">Merek</label>

                    <select id="brand" name="brand">
                        <option value="">Semua Merek</option>

                        @foreach($brands as $brand)
                        <option
                            value="{{ $brand }}"
                            @selected($filters['brand']===$brand)>
                            {{ $brand }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="ds-field">
                    <label for="sort_by">Urut Berdasarkan</label>

                    <select id="sort_by" name="sort_by">
                        <option value="code" @selected($filters['sort_by']==='code' )>
                            Kode Item
                        </option>
                        <option value="name" @selected($filters['sort_by']==='name' )>
                            Nama Item
                        </option>
                        <option value="selling_price" @selected($filters['sort_by']==='selling_price' )>
                            Harga Jual
                        </option>
                        <option value="cost_price" @selected($filters['sort_by']==='cost_price' )>
                            Harga Pokok
                        </option>
                    </select>
                </div>

                <div class="ds-field ds-filter-submit">
                    <label>&nbsp;</label>

                    <button type="submit" class="ds-btn ds-primary">
                        Cari Item
                    </button>
                </div>

                <input type="hidden" name="sort_direction" value="{{ $filters['sort_direction'] }}">

            </div>

        </form>

    </div>

    {{-- TABEL DATASHEET --}}
    <div class="ds-panel">

        <div class="ds-title">
            Daftar Harga Item
            <span class="ds-muted" style="font-weight:400;">
                ({{ $items->total() }} data)
            </span>
        </div>

        <form
            id="price-save-form"
            method="POST"
            action="{{ route('item-price-sheet.save') }}">
            @csrf

            <input
                type="hidden"
                name="price_type"
                value="{{ $filters['price_type'] }}">

            <div class="ds-table-wrap">

                <table class="ds-table">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE ITEM</th>
                            <th>BARCODE</th>
                            <th>NAMA ITEM</th>
                            <th>JENIS</th>
                            <th>SATUAN</th>
                            <th>RAK</th>
                            <th>HARGA POKOK</th>
                            <th>HARGA JUAL / NILAI</th>

                            @if($filters['price_type'] === 'quantity')
                            <th>JUMLAH MIN</th>
                            <th>JUMLAH MAX</th>
                            @endif

                            @if($filters['price_type'] === 'level')
                            <th>LEVEL</th>
                            @endif

                            <th>MEREK</th>
                            <th>KETERANGAN</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($items as $index => $item)

                        @php
                        $matchingPrices = $item->prices->where(
                        'price_type',
                        $filters['price_type']
                        );

                        $detail = $filters['price_type'] === 'quantity'
                        ? $matchingPrices->sortBy('min_quantity')->first()
                        : $matchingPrices->first();
                        @endphp
                        <tr>

                            <td>
                                {{ $items->firstItem() + $index }}
                            </td>

                            <td class="ds-code">
                                {{ $item->code }}
                            </td>

                            <td>
                                {{ $item->barcode ?: '-' }}
                            </td>

                            <td>
                                {{ $item->name }}
                            </td>

                            <td>
                                {{ $item->categoryMaster?->name ?? $item->category ?? '-' }}
                            </td>

                            <td>
                                {{ $item->unitMaster?->name ?? $item->base_unit }}
                            </td>

                            <td>
                                {{ $item->rack ?: '-' }}
                            </td>

                            <td class="ds-price">
                                {{ number_format((float) $item->cost_price, 2, ',', '.') }}
                            </td>

                            <td>

                                @if($filters['price_type'] === 'none')
                                <span class="ds-muted">Tidak digunakan</span>

                                @else
                                <input
                                    type="hidden"
                                    name="rows[{{ $index }}][item_id]"
                                    value="{{ $item->id }}">

                                <input
                                    type="number"
                                    name="rows[{{ $index }}][price]"
                                    value="{{ old(
                                                'rows.' . $index . '.price',
                                                $item->sheet_price
                                            ) }}"
                                    min="0"
                                    step="0.01"
                                    required
                                    aria-label="Harga jual {{ $item->name }}">
                                @endif

                            </td>

                            @if($filters['price_type'] === 'quantity')

                            <td>
                                <input
                                    class="ds-quantity-input"
                                    type="number"
                                    name="rows[{{ $index }}][min_quantity]"
                                    min="0.001"
                                    step="0.001"
                                    value="{{ $detail?->min_quantity ?? 1 }}"
                                    required>
                            </td>

                            <td>
                                <input
                                    class="ds-quantity-input"
                                    type="number"
                                    name="rows[{{ $index }}][max_quantity]"
                                    min="0.001"
                                    step="0.001"
                                    value="{{ $detail?->max_quantity }}"
                                    placeholder="Tidak dibatasi">
                            </td>

                            @endif

                            @if($filters['price_type'] === 'level')
                            <td>
                                1
                                <input
                                    type="hidden"
                                    name="rows[{{ $index }}][price_level]"
                                    value="1">
                            </td>
                            @endif

                            <td>
                                {{ $item->brand ?: '-' }}
                            </td>

                            <td>
                                {{ $item->description ?: '-' }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td
                                colspan="{{ $filters['price_type'] === 'quantity' ? 13 : ($filters['price_type'] === 'level' ? 12 : 11) }}"
                                class="ds-empty">
                                Tidak ada data item yang ditemukan.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($filters['price_type'] !== 'none' && $items->count() > 0)
            <div class="ds-note">
                <strong>Petunjuk:</strong>

                @if($filters['price_type'] === 'single')
                Harga pada tabel akan memperbarui harga jual utama item.
                @elseif($filters['price_type'] === 'unit')
                Harga disimpan berdasarkan satuan utama item.
                @elseif($filters['price_type'] === 'quantity')
                Harga disimpan berdasarkan batas jumlah minimal dan maksimal.
                @elseif($filters['price_type'] === 'level')
                Harga saat ini disimpan pada Level Harga 1.
                @endif
            </div>
            @endif

            @if($items->hasPages())
            <div class="ds-pagination">

                <span>
                    Halaman {{ $items->currentPage() }}
                    dari {{ $items->lastPage() }}
                </span>

                <div class="ds-pagination-links">
                    @if($items->onFirstPage())
                    <span class="ds-muted">Sebelumnya</span>
                    @else
                    <a href="{{ $items->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    @if($items->hasMorePages())
                    <a href="{{ $items->nextPageUrl() }}">Berikutnya</a>
                    @else
                    <span class="ds-muted">Berikutnya</span>
                    @endif
                </div>

            </div>
            @endif

            {{-- Simpan dan Batal --}}
            <div class="ds-actions ds-no-print">

                <div class="ds-action-group">

                    @if($filters['price_type'] !== 'none' && $items->count() > 0)
                    <button
                        type="submit"
                        class="ds-btn ds-primary">
                        Simpan
                    </button>
                    @endif

                    <a
                        href="{{ route('item-price-sheet.index') }}"
                        class="ds-btn ds-secondary">
                        Batal
                    </a>

                    <a
                        href="{{ route('module.show', 'master-data') }}"
                        class="ds-btn ds-secondary">
                        Tutup
                    </a>

                </div>

            </div>

        </form>

    </div>

    {{-- IMPORT DAN EXPORT --}}
    <div class="ds-panel ds-no-print">

        <div class="ds-title">
            Import / Export Datasheet
        </div>

        <div class="ds-actions" style="margin-top:0;">

            <form
                method="GET"
                action="{{ route('item-price-sheet.export') }}">
                <input type="hidden" name="keyword_1" value="{{ $filters['keyword_1'] }}">
                <input type="hidden" name="keyword_2" value="{{ $filters['keyword_2'] }}">
                <input type="hidden" name="brand" value="{{ $filters['brand'] }}">
                <input type="hidden" name="price_type" value="{{ $filters['price_type'] }}">

                <button type="submit" class="ds-btn ds-success">
                    Export Excel (CSV)
                </button>
            </form>

            <form
                method="POST"
                action="{{ route('item-price-sheet.import') }}"
                enctype="multipart/form-data"
                class="ds-import">
                @csrf

                <input
                    type="hidden"
                    name="price_type"
                    value="{{ $filters['price_type'] }}">

                <div class="ds-field">
                    <label for="import-file">File CSV</label>

                    <input
                        id="import-file"
                        type="file"
                        name="file"
                        accept=".csv,.txt"
                        required>
                </div>

                <button
                    type="submit"
                    class="ds-btn ds-primary"
                    @disabled($filters['price_type']==='none' )>
                    Import Excel (CSV)
                </button>

            </form>

        </div>

        <div class="ds-note">
            Format impor menggunakan CSV dengan pemisah titik koma.
            Kolom wajib: <strong>Kode Item</strong> dan <strong>Harga Jual</strong>.
            Ekspor menghasilkan file CSV yang dapat dibuka menggunakan Microsoft Excel.
        </div>

    </div>

</div>

@endsection