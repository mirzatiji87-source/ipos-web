@extends('layouts.app')

@section('title', 'Kartu Stok | iPos Web')
@section('breadcrumb', 'Master Data / Kartu Stok')
@section('page_heading', 'Kartu Stok')

@section('content')

<style>
    .sc-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .sc-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 18px;
        min-width: 0;
    }

    .sc-filters {
        display: grid;
        grid-template-columns: minmax(180px, 1.5fr) minmax(130px, 1fr) minmax(100px, .6fr) minmax(160px, 1fr) auto;
        gap: 12px;
        align-items: end;
    }

    .sc-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .sc-field label {
        color: #374151;
        font-size: 12px;
        font-weight: 600;
    }

    .sc-field input,
    .sc-field select {
        width: 100%;
        min-width: 0;
        height: 39px;
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        background: white;
        font-size: 13px;
    }

    .sc-field input:focus,
    .sc-field select:focus {
        outline: none;
        border-color: #2563eb;
    }

    .sc-item-name {
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
        min-height: 15px;
    }

    .sc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 39px;
        padding: 0 15px;
        border: 0;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .sc-primary {
        color: white;
        background: #2563eb;
    }

    .sc-secondary {
        color: #374151;
        background: #e5e7eb;
    }

    .sc-btn:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .sc-alert {
        padding: 12px 14px;
        border-radius: 7px;
        font-size: 12px;
    }

    .sc-success {
        color: #166534;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    .sc-error {
        color: #991b1b;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .sc-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 7px;
    }

    .sc-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: collapse;
        font-size: 12px;
        white-space: nowrap;
    }

    .sc-table th {
        padding: 11px 12px;
        text-align: left;
        color: #374151;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .sc-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }

    .sc-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .sc-number {
        text-align: right !important;
        font-variant-numeric: tabular-nums;
    }

    .sc-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .sc-summary-item {
        padding: 13px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 7px;
        min-width: 0;
    }

    .sc-summary-item span {
        display: block;
        margin-bottom: 7px;
        color: #64748b;
        font-size: 11px;
    }

    .sc-summary-item strong {
        color: #1f2937;
        font-size: 17px;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .sc-bottom-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .sc-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sc-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .sc-heading {
        margin-bottom: 15px;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
    }

    @media (max-width: 900px) {
        .sc-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .sc-process {
            grid-column: 1 / -1;
        }

        .sc-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .sc-panel {
            padding: 12px;
        }

        .sc-filters {
            grid-template-columns: 1fr;
        }

        .sc-process {
            grid-column: auto;
        }

        .sc-process button {
            width: 100%;
        }

        .sc-summary {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .sc-summary-item strong {
            font-size: 14px;
        }

        .sc-bottom-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .sc-action-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .sc-bottom-actions>a {
            width: 100%;
        }
    }

    @media print {
        body {
            background: white !important;
        }

        nav,
        aside,
        header,
        .sc-no-print,
        .sc-bottom-actions a,
        .sc-bottom-actions button {
            display: none !important;
        }

        .sc-panel {
            border: 0;
            padding: 0;
        }

        .sc-table-wrap {
            overflow: visible;
        }

        .sc-table {
            min-width: 0;
            white-space: normal;
        }

        .sc-table th,
        .sc-table td {
            font-size: 9px;
            padding: 6px;
        }
    }
</style>

<div class="sc-page">

    @if($errors->any())
    <div class="sc-alert sc-error">
        <strong>Periksa kembali filter:</strong>

        <ul style="padding-left: 18px; margin-top: 7px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="sc-panel sc-no-print">

        <div class="sc-heading">Filter Kartu Stok</div>

        <form method="GET" action="{{ route('stock-card.index') }}">

            <input type="hidden" name="process" value="1">

            <div class="sc-filters">

                <div class="sc-field">
                    <label for="item_code">Kode Item</label>

                    <input
                        id="item_code"
                        name="item_code"
                        type="search"
                        list="item-codes"
                        value="{{ $filters['item_code'] }}"
                        placeholder="Cari kode item..."
                        autocomplete="off"
                        required>

                    <datalist id="item-codes">
                        @foreach($items as $option)
                        <option
                            value="{{ $option->code }}"
                            data-name="{{ $option->name }}">
                        </option>
                        @endforeach
                    </datalist>

                    <div class="sc-item-name" id="selected-item-name">
                        {{ $item?->name ?? 'Pilih item terlebih dahulu.' }}
                    </div>
                </div>

                <div class="sc-field">
                    <label for="month">Periode Bulan</label>

                    <select id="month" name="month">
                        @foreach([
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                        ] as $number => $monthName)
                        <option
                            value="{{ $number }}"
                            @selected((int) $filters['month']===$number)>
                            {{ $monthName }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="sc-field">
                    <label for="year">Tahun</label>

                    <input
                        id="year"
                        name="year"
                        type="number"
                        min="2000"
                        max="2100"
                        value="{{ $filters['year'] }}">
                </div>

                <div class="sc-field">
                    <label for="warehouse_id">Gudang</label>

                    <select id="warehouse_id" name="warehouse_id">
                        <option value="">Semua Gudang</option>

                        @foreach($warehouses as $warehouse)
                        <option
                            value="{{ $warehouse->id }}"
                            @selected((string) $filters['warehouse_id']===(string) $warehouse->id)
                            >
                            {{ $warehouse->code }} - {{ $warehouse->function }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="sc-process">
                    <button type="submit" class="sc-btn sc-primary">
                        Proses
                    </button>
                </div>

            </div>

        </form>
    </div>

    @if($processed && $item)

    <div class="sc-panel">

        <div class="sc-heading">
            Kartu Stok: {{ $item->code }} - {{ $item->name }}
        </div>

        <div class="sc-table-wrap">

            <table class="sc-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NO TRANSAKSI</th>
                        <th>KANTOR</th>
                        <th>TANGGAL</th>
                        <th>TIPE</th>
                        <th>KETERANGAN</th>
                        <th class="sc-number">MASUK</th>
                        <th class="sc-number">KELUAR</th>
                        <th class="sc-number">SALDO</th>
                        <th>SUPPLIER/PELANGGAN</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($movements as $index => $movement)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $movement->transaction_number ?: '-' }}</td>

                        <td>{{ $movement->office ?: '-' }}</td>

                        <td>
                            {{ $movement->transaction_date->format('d/m/Y') }}
                        </td>

                        <td>{{ $movement->transaction_type }}</td>

                        <td>{{ $movement->description ?: '-' }}</td>

                        <td class="sc-number">
                            {{ number_format((float) $movement->quantity_in, 3, ',', '.') }}
                        </td>

                        <td class="sc-number">
                            {{ number_format((float) $movement->quantity_out, 3, ',', '.') }}
                        </td>

                        <td class="sc-number">
                            <strong>
                                {{ number_format($movement->running_balance, 3, ',', '.') }}
                            </strong>
                        </td>

                        <td>{{ $movement->party_name ?: '-' }}</td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="10" class="sc-empty">
                            Belum ada mutasi stok pada periode ini.
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="sc-summary">

            <div class="sc-summary-item">
                <span>Total Masuk</span>
                <strong>
                    {{ number_format($totals['total_in'], 3, ',', '.') }}
                </strong>
            </div>

            <div class="sc-summary-item">
                <span>Total Keluar</span>
                <strong>
                    {{ number_format($totals['total_out'], 3, ',', '.') }}
                </strong>
            </div>

            <div class="sc-summary-item">
                <span>Saldo Awal</span>
                <strong>
                    {{ number_format($totals['opening_balance'], 3, ',', '.') }}
                </strong>
            </div>

            <div class="sc-summary-item">
                <span>Saldo Akhir</span>
                <strong>
                    {{ number_format($totals['closing_balance'], 3, ',', '.') }}
                </strong>
            </div>

        </div>

        <div class="sc-bottom-actions sc-no-print">

            <div class="sc-action-group">

                <button
                    type="button"
                    class="sc-btn sc-secondary"
                    disabled
                    title="Menunggu modul transaksi selesai dibuat.">
                    Buka Transaksi
                </button>

                <button
                    type="button"
                    class="sc-btn sc-primary"
                    onclick="window.print()">
                    Cetak
                </button>

            </div>

            <a
                href="{{ route('module.show', 'master-data') }}"
                class="sc-btn sc-secondary">
                Tutup
            </a>

        </div>

    </div>

    @elseif($processed)

    <div class="sc-panel">
        <div class="sc-empty">
            Item tidak ditemukan.
        </div>
    </div>

    @else

    <div class="sc-panel">
        <div class="sc-empty">
            Pilih kode item, periode, dan gudang, lalu tekan Proses.
        </div>
    </div>

    @endif

</div>

<script>
    const itemInput = document.getElementById('item_code');
    const itemName = document.getElementById('selected-item-name');
    const itemOptions = document.querySelectorAll('#item-codes option');

    function updateItemName() {
        const selected = Array.from(itemOptions).find(option =>
            option.value.toUpperCase() === itemInput.value.trim().toUpperCase()
        );

        itemName.textContent = selected ?
            selected.dataset.name :
            'Kode item belum dipilih dari daftar.';
    }

    itemInput.addEventListener('input', updateItemName);
</script>

@endsection