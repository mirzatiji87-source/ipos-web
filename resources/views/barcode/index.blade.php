@extends('layouts.app')

@section('title', 'Barcode | iPos Web')
@section('breadcrumb', 'Master Data / Barcode')
@section('page_heading', 'Cetak Barcode')

@section('content')

<style>
    .bc-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .bc-layout {
        display: grid;
        grid-template-columns: 285px minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }

    .bc-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        padding: 16px;
        min-width: 0;
    }

    .bc-title {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 14px;
    }

    .bc-options {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .bc-option {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 12px;
        line-height: 1.5;
        cursor: pointer;
        color: #374151;
    }

    .bc-option input {
        margin-top: 2px;
        accent-color: #2563eb;
    }

    .bc-divider {
        border: 0;
        border-top: 1px solid #e5e7eb;
        margin: 18px 0;
    }

    .bc-template-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .bc-template {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 12px;
        cursor: pointer;
        color: #475569;
    }

    .bc-template input {
        accent-color: #2563eb;
    }

    .bc-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 15px;
    }

    .bc-field label {
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    .bc-field input,
    .bc-field select {
        width: 100%;
        min-width: 0;
        height: 37px;
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 12px;
        background: #fff;
    }

    .bc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 8px 13px;
        border: 0;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .bc-primary {
        background: #2563eb;
        color: #fff;
    }

    .bc-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .bc-danger {
        background: #dc2626;
        color: #fff;
    }

    .bc-process {
        width: 100%;
        margin-top: 18px;
    }

    .bc-process button {
        width: 100%;
    }

    .bc-open-picker {
        width: 100%;
        min-height: 48px;
        border: 1px dashed #93c5fd;
        border-radius: 7px;
        color: #1d4ed8;
        background: #eff6ff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .bc-selected-count {
        margin-top: 10px;
        font-size: 11px;
        color: #64748b;
    }

    .bc-table-wrap {
        overflow-x: auto;
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 7px;
    }

    .bc-table {
        width: 100%;
        min-width: 1200px;
        border-collapse: collapse;
        font-size: 11px;
    }

    .bc-table th {
        padding: 11px 9px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
        white-space: nowrap;
        text-align: left;
    }

    .bc-table td {
        padding: 10px 9px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        white-space: nowrap;
    }

    .bc-table tr:last-child td {
        border-bottom: 0;
    }

    .bc-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #94a3b8 !important;
    }

    .bc-error {
        padding: 12px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 12px;
    }

    /* Popup Daftar Item */

    .bc-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        padding: 24px;
        align-items: center;
        justify-content: center;
        background: rgb(15 23 42 / 55%);
    }

    .bc-modal.open {
        display: flex;
    }

    .bc-modal-window {
        display: flex;
        flex-direction: column;
        width: min(1250px, 100%);
        max-height: 90vh;
        background: #fff;
        border-radius: 9px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgb(0 0 0 / 20%);
    }

    .bc-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 15px 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .bc-modal-header strong {
        font-size: 14px;
        color: #1f2937;
    }

    .bc-modal-header button {
        background: none;
        border: 0;
        font-size: 22px;
        cursor: pointer;
        color: #64748b;
    }

    .bc-modal-body {
        padding: 16px;
        overflow: auto;
        min-height: 0;
    }

    .bc-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 15px;
    }

    .bc-filter-grid .wide {
        grid-column: span 4;
    }

    .bc-filter-grid .half {
        grid-column: span 2;
    }

    .bc-search-actions {
        display: flex;
        align-items: end;
        gap: 7px;
    }

    .bc-search-actions button {
        width: 100%;
    }

    .bc-modal-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px 16px;
        border-top: 1px solid #e5e7eb;
    }

    .bc-footer-left,
    .bc-footer-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .bc-muted {
        color: #94a3b8;
        font-size: 11px;
    }

    /* Preview label */

    .bc-preview {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        padding: 18px;
    }

    .bc-label-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 12px;
    }

    .bc-label {
        width: 100%;
        min-width: 0;
        min-height: 85px;
        padding: 9px;
        overflow: hidden;
        border: 1px dashed #cbd5e1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        text-align: center;
        background: #fff;
        color: #111827;
    }

    .bc-label-name {
        font-size: 10px;
        font-weight: 600;
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .bc-label svg {
        display: block;
        max-width: 100%;
        max-height: 55px;
    }

    .bc-label-code {
        font-size: 9px;
        letter-spacing: .4px;
    }

    .bc-preview-actions {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    @media (max-width: 1000px) {
        .bc-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bc-filter-grid .wide {
            grid-column: span 2;
        }

        .bc-filter-grid .half {
            grid-column: span 1;
        }
    }

    @media (max-width: 760px) {
        .bc-layout {
            grid-template-columns: 1fr;
        }

        .bc-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .bc-modal {
            padding: 8px;
        }

        .bc-modal-window {
            max-height: 96vh;
        }

        .bc-modal-body {
            padding: 10px;
        }
    }

    @media (max-width: 480px) {
        .bc-panel {
            padding: 12px;
        }

        .bc-options {
            grid-template-columns: 1fr;
        }

        .bc-filter-grid {
            grid-template-columns: 1fr;
        }

        .bc-filter-grid .wide,
        .bc-filter-grid .half {
            grid-column: 1;
        }

        .bc-modal-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .bc-footer-left,
        .bc-footer-right {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .bc-footer-left .bc-muted {
            grid-column: 1 / -1;
        }

        .bc-preview-actions {
            flex-direction: column;
        }

        .bc-preview-actions button,
        .bc-preview-actions a {
            width: 100%;
        }

        .bc-label-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        body * {
            visibility: hidden !important;
        }

        #barcode-print-area,
        #barcode-print-area * {
            visibility: visible !important;
        }

        #barcode-print-area {
            position: absolute;
            inset: 0;
            width: 100%;
            padding: 0;
            border: 0;
        }

        .bc-label-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0;
        }

        .bc-label {
            break-inside: avoid;
            border: none;
        }

        .bc-label[data-template="rol_106x28mm"] {
            width: 106mm;
            height: 28mm;
        }

        .bc-label[data-template="rol_96x18mm"] {
            width: 96mm;
            height: 18mm;
        }

        .bc-label[data-template="tj_107_ok"] {
            width: 70mm;
            height: 30mm;
        }
    }
</style>

<div
    class="bc-page"
    id="barcode-page"
    data-selected-ids="{{ json_encode(array_map('intval', $filters['item_ids'])) }}"></div>

@if($errors->any())
<div class="bc-error">
    <strong>Periksa kembali:</strong>
    <ul style="padding-left: 18px; margin-top: 6px;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bc-layout">

    {{-- Panel Kiri: Pilihan Cetak --}}
    <div class="bc-panel">

        <div class="bc-title">Opsi Pilihan Cetak:</div>

        <form
            id="barcode-print-form"
            method="GET"
            action="{{ route('barcode.index') }}">
            <input type="hidden" name="preview" value="1">

            <div class="bc-options">

                <label class="bc-option">
                    <input
                        type="radio"
                        name="mode"
                        value="single"
                        @checked($filters['mode']==='single' )>
                    Cetak 1 Item untuk ditempel di barang
                </label>

                <label class="bc-option">
                    <input
                        type="radio"
                        name="mode"
                        value="all"
                        @checked($filters['mode']==='all' )>
                    Cetak Semua Item untuk ditaruh pada rak
                </label>

                <label class="bc-option">
                    <input
                        type="radio"
                        name="mode"
                        value="selected"
                        @checked($filters['mode']==='selected' )>
                    Cetak Beberapa Item tempel dibarang
                </label>

                <label class="bc-option">
                    <input
                        type="radio"
                        name="mode"
                        value="shelf"
                        @checked($filters['mode']==='shelf' )>
                    Tempel Beberapa Item ditaruh pada rak
                </label>

            </div>

            <div class="bc-divider"></div>

            <div class="bc-title">Pilihan Template:</div>

            <div class="bc-template-list">
                @foreach($templates as $key => $template)
                <label class="bc-template">
                    <input
                        type="radio"
                        name="template"
                        value="{{ $key }}"
                        @checked($filters['template']===$key)>
                    {{ $template }}
                </label>
                @endforeach
            </div>

            <div class="bc-field">
                <label for="source_column">Sumber Barcode</label>
                <select id="source_column" name="source_column">
                    <option value="code" @selected($filters['source_column']==='code' )>
                        Kode Item
                    </option>
                    <option value="barcode" @selected($filters['source_column']==='barcode' )>
                        Barcode Item
                    </option>
                </select>
            </div>

            <div class="bc-field">
                <label for="quantity">Jumlah Label (khusus 1 item)</label>
                <input
                    id="quantity"
                    type="number"
                    name="quantity"
                    min="1"
                    max="200"
                    value="{{ $filters['quantity'] }}">
            </div>

            {{-- Daftar item tersembunyi --}}
            <div id="barcode-hidden-items">
                @foreach($filters['item_ids'] as $id)
                <input type="hidden" name="item_ids[]" value="{{ $id }}">
                @endforeach
            </div>

            <div class="bc-selected-count">
                <span id="selected-item-count">
                    {{ count($filters['item_ids']) }} item dipilih
                </span>
            </div>

            <div class="bc-process">
                <button
                    type="button"
                    class="bc-open-picker"
                    id="open-item-picker">
                    <span>+ Pilih Item / Buka Daftar Item</span>
                </button>
            </div>

            <div class="bc-process">
                <button type="submit" class="bc-btn bc-primary">
                    Preview Barcode
                </button>
            </div>

        </form>

    </div>

    {{-- Panel Kanan: Petunjuk --}}
    <div class="bc-panel">

        <div class="bc-title">Barcode Item</div>

        <p style="font-size:12px; line-height:1.8; color:#64748b;">
            Pilih metode cetak, tentukan template label, lalu pilih
            item dari daftar item. Sistem akan membuat barcode
            berdasarkan kode item atau barcode yang sudah tersimpan.
        </p>

        <div style="
                margin-top:18px;
                padding:15px;
                background:#eff6ff;
                border:1px solid #bfdbfe;
                border-radius:7px;
                color:#1e40af;
                font-size:12px;
                line-height:1.8;
            ">
            <strong>Informasi:</strong>
            <ul style="padding-left:18px; margin-top:7px;">
                <li>Format barcode: Code 128.</li>
                <li>Template mengikuti pilihan di sebelah kiri.</li>
                <li>Jumlah label untuk satu item bisa ditentukan sendiri.</li>
                <li>Data label diambil langsung dari Master Barang.</li>
                <li>Supplier belum tersedia karena relasi item-supplier belum dibuat.</li>
            </ul>
        </div>

        <div style="
                margin-top:18px;
                font-size:11px;
                color:#64748b;
                line-height:1.7;
            ">
            BarTender belum diintegrasikan. Pencetakan web menggunakan
            fitur cetak browser.
        </div>

    </div>

</div>

{{-- Popup Daftar Item --}}
<div
    class="bc-modal {{ request()->boolean('picker') ? 'open' : '' }}"
    id="item-picker-modal"
    aria-hidden="{{ request()->boolean('picker') ? 'false' : 'true' }}">

    <div class="bc-modal-window">

        <div class="bc-modal-header">
            <strong>Daftar Item</strong>

            <button
                type="button"
                id="close-item-picker-top"
                aria-label="Tutup daftar item">
                ×
            </button>
        </div>

        <div class="bc-modal-body">

            <form
                method="GET"
                action="{{ route('barcode.index') }}"
                id="item-filter-form">
                <input type="hidden" name="picker" value="1">

                {{-- Pertahankan pilihan cetak --}}
                <input type="hidden" name="mode" value="{{ $filters['mode'] }}">
                <input type="hidden" name="source_column" value="{{ $filters['source_column'] }}">
                <input type="hidden" name="quantity" value="{{ $filters['quantity'] }}">
                <input type="hidden" name="template" value="{{ $filters['template'] }}">

                <div id="filter-selected-items">
                    @foreach($filters['item_ids'] as $id)
                    <input type="hidden" name="item_ids[]" value="{{ $id }}">
                    @endforeach
                </div>

                <div class="bc-filter-grid">

                    <div class="bc-field wide">
                        <label for="keyword_1">Kata Kunci 1</label>
                        <input
                            id="keyword_1"
                            type="text"
                            name="keyword_1"
                            value="{{ $filters['keyword_1'] }}"
                            placeholder="Kode item, barcode, atau nama item...">
                    </div>

                    <div class="bc-field half">
                        <label for="keyword_2">Kata Kunci 2</label>
                        <input
                            id="keyword_2"
                            type="text"
                            name="keyword_2"
                            value="{{ $filters['keyword_2'] }}"
                            placeholder="Jenis / Satuan / Rak">
                    </div>

                    <div class="bc-field half">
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

                    <div class="bc-field half">
                        <label for="keyword_3">Kata Kunci 3 (Keterangan)</label>
                        <input
                            id="keyword_3"
                            type="text"
                            name="keyword_3"
                            value="{{ $filters['keyword_3'] }}"
                            placeholder="Keterangan item">
                    </div>

                    <div class="bc-field half">
                        <label for="warehouse">Kantor/Gudang</label>
                        <select id="warehouse" name="warehouse">
                            <option value="">Semua Gudang</option>
                            @foreach($warehouses as $warehouse)
                            <option
                                value="{{ $warehouse->code }}"
                                @selected($filters['warehouse']===$warehouse->code)
                                >
                                {{ $warehouse->code }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bc-field half">
                        <label>Kode Supplier</label>
                        <input
                            type="text"
                            value=""
                            placeholder="Belum tersedia"
                            disabled>
                    </div>

                    <div class="bc-field half">
                        <label for="sort_by">Urut Berdasarkan</label>

                        <select id="sort_by" name="sort_by">
                            <option value="code" @selected($filters['sort_by']==='code' )>
                                Kode Item
                            </option>
                            <option value="name" @selected($filters['sort_by']==='name' )>
                                Nama Item
                            </option>
                            <option value="barcode" @selected($filters['sort_by']==='barcode' )>
                                Barcode
                            </option>
                            <option value="selling_price" @selected($filters['sort_by']==='selling_price' )>
                                Harga Jual
                            </option>
                        </select>
                    </div>

                    <div class="bc-field half">
                        <label for="sort_direction">Arah Urutan</label>

                        <select id="sort_direction" name="sort_direction">
                            <option value="asc" @selected($filters['sort_direction']==='asc' )>
                                Naik
                            </option>
                            <option value="desc" @selected($filters['sort_direction']==='desc' )>
                                Turun
                            </option>
                        </select>
                    </div>

                    <div class="bc-field half bc-search-actions">
                        <button type="submit" class="bc-btn bc-primary">
                            Cari Item
                        </button>
                        <a
                            href="{{ route('barcode.index', ['picker' => 1]) }}"
                            class="bc-btn bc-secondary">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

            <div class="bc-title">
                Daftar Item
                <span class="bc-muted">
                    ({{ $items->count() }} data ditampilkan, maksimal 500)
                </span>
            </div>

            <div class="bc-table-wrap">
                <table class="bc-table">

                    <thead>
                        <tr>
                            <th>PILIH</th>
                            <th>KODE ITEM</th>
                            <th>BARCODE</th>
                            <th>NAMA ITEM</th>
                            <th>STOK</th>
                            <th>SATUAN</th>
                            <th>RAK</th>
                            <th>JENIS</th>
                            <th class="price-col">HARGA JUAL</th>
                            <th>MEREK</th>
                            <th>TIPE</th>
                            <th>KETERANGAN</th>
                            <th>SUPPLIER</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>
                                <input
                                    type="checkbox"
                                    class="bc-row-check"
                                    value="{{ $item->id }}"
                                    @checked(in_array(
                                    $item->id,
                                array_map('intval', $filters['item_ids'])
                                ))
                                >
                            </td>

                            <td><strong>{{ $item->code }}</strong></td>

                            <td>{{ $item->barcode ?: '-' }}</td>

                            <td>{{ $item->name }}</td>

                            <td>
                                {{ number_format((float) ($item->stock_balance ?? 0), 3, ',', '.') }}
                            </td>

                            <td>{{ $item->unitMaster?->name ?? $item->base_unit }}</td>

                            <td>{{ $item->rack ?: '-' }}</td>

                            <td>{{ $item->categoryMaster?->name ?? $item->category ?? '-' }}</td>

                            <td class="price-col">
                                {{ number_format((float) $item->selling_price, 2, ',', '.') }}
                            </td>

                            <td>{{ $item->brand ?: '-' }}</td>

                            <td>
                                {{ \App\Models\Item::TYPES[$item->item_type] ?? $item->item_type }}
                            </td>

                            <td>{{ $item->description ?: '-' }}</td>

                            <td>
                                <span class="bc-muted">Belum terkait</span>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="13" class="bc-empty">
                                Tidak ada data yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        <div class="bc-modal-footer">

            <div class="bc-footer-left">
                <button
                    type="button"
                    class="bc-btn bc-primary"
                    id="add-selected-items">
                    + Tambah
                </button>

                <button
                    type="button"
                    class="bc-btn bc-secondary"
                    id="toggle-item-price">
                    Lihat Harga
                </button>

                <span class="bc-muted" id="pending-item-count">
                    0 item dipilih
                </span>
            </div>

            <div class="bc-footer-right">

                <button
                    type="button"
                    class="bc-btn bc-primary"
                    id="confirm-selected-items">
                    ✓ Pilih
                </button>

                <button
                    type="button"
                    class="bc-btn bc-secondary"
                    id="close-item-picker">
                    Tutup
                </button>

            </div>

        </div>

    </div>
</div>

{{-- Preview barcode --}}
@if($processed)
<div class="bc-preview" id="barcode-print-area">

    <div class="bc-title">
        Preview Barcode
        ({{ $labels->count() }} label)
    </div>

    <div class="bc-label-grid">
        @foreach($labels as $label)
        <div
            class="bc-label"
            data-template="{{ $filters['template'] }}">
            <div class="bc-label-name">
                {{ $label['item']->name }}
            </div>

            <svg
                class="barcode-svg"
                data-value="{{ $label['value'] }}"></svg>

            <div class="bc-label-code">
                {{ $label['value'] }}
            </div>
        </div>
        @endforeach
    </div>

    <div class="bc-preview-actions">
        <a
            href="{{ route('barcode.index') }}"
            class="bc-btn bc-secondary">
            Kembali
        </a>

        <button
            type="button"
            class="bc-btn bc-primary"
            onclick="window.print()">
            Cetak Barcode
        </button>
    </div>

</div>
@endif

</div>

{{-- JsBarcode: membutuhkan akses internet untuk memuat library CDN --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const page = document.getElementById('barcode-page');
        const modal = document.getElementById('item-picker-modal');

        const selectedIds = new Set(
            JSON.parse(page.dataset.selectedIds || '[]').map(Number)
        );

        const pendingIds = new Set(selectedIds);

        const itemCount = document.getElementById('selected-item-count');
        const pendingCount = document.getElementById('pending-item-count');

        const hiddenItems = document.getElementById('barcode-hidden-items');
        const filterHiddenItems = document.getElementById('filter-selected-items');

        function openModal() {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function syncSelectedItems() {
            hiddenItems.innerHTML = '';
            filterHiddenItems.innerHTML = '';

            selectedIds.forEach(function(id) {
                [hiddenItems, filterHiddenItems].forEach(function(container) {
                    const input = document.createElement('input');

                    input.type = 'hidden';
                    input.name = 'item_ids[]';
                    input.value = id;

                    container.appendChild(input);
                });
            });

            itemCount.textContent = selectedIds.size + ' item dipilih';
        }

        function syncPendingCount() {
            pendingCount.textContent = pendingIds.size + ' item dipilih';
        }

        function applyPendingItems() {
            selectedIds.clear();

            pendingIds.forEach(function(id) {
                selectedIds.add(id);
            });

            syncSelectedItems();
            syncPendingCount();
        }

        document.getElementById('open-item-picker')
            .addEventListener('click', openModal);

        document.getElementById('close-item-picker')
            .addEventListener('click', closeModal);

        document.getElementById('close-item-picker-top')
            .addEventListener('click', closeModal);

        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && modal.classList.contains('open')) {
                closeModal();
            }
        });

        document.querySelectorAll('.bc-row-check').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const id = Number(this.value);

                if (this.checked) {
                    pendingIds.add(id);
                } else {
                    pendingIds.delete(id);
                }

                syncPendingCount();
            });
        });

        document.getElementById('add-selected-items')
            .addEventListener('click', applyPendingItems);

        document.getElementById('confirm-selected-items')
            .addEventListener('click', function() {
                applyPendingItems();
                closeModal();
            });

        document.getElementById('toggle-item-price')
            .addEventListener('click', function() {
                document.querySelectorAll('.price-col').forEach(function(column) {
                    column.style.display =
                        column.style.display === 'none' ? '' : 'none';
                });

                this.textContent =
                    this.textContent === 'Lihat Harga' ?
                    'Sembunyikan Harga' :
                    'Lihat Harga';
            });

        syncSelectedItems();
        syncPendingCount();

        // Generate barcode jika halaman preview memiliki SVG.
        const barcodeElements = document.querySelectorAll('.barcode-svg');

        if (barcodeElements.length > 0) {
            if (typeof JsBarcode !== 'undefined') {
                barcodeElements.forEach(function(svg) {
                    JsBarcode(svg, svg.dataset.value, {
                        format: 'CODE128',
                        displayValue: false,
                        height: 42,
                        width: 1.5,
                        margin: 2,
                        background: '#ffffff',
                        lineColor: '#111111'
                    });
                });
            } else {
                alert('Library barcode gagal dimuat. Periksa koneksi internet.');
            }
        }
    });
</script>

@endsection