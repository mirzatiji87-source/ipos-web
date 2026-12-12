@extends('layouts.app')

@section('title', 'Disk. Periode | iPos Web')
@section('breadcrumb', 'Master Data / Disk. Periode')
@section('page_heading', 'Daftar Disk. Periode / Potongan')

@section('content')

@include('partials.master-styles')

<style>
    .dp-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .dp-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        padding: 17px;
        min-width: 0;
    }

    .dp-toolbar,
    .dp-search,
    .dp-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .dp-search {
        justify-content: flex-start;
        flex: 1;
    }

    .dp-search input,
    .dp-search select {
        height: 38px;
        min-width: 0;
        padding: 8px 11px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 12px;
    }

    .dp-search input {
        flex: 1;
        min-width: 180px;
    }

    .dp-btn {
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

    .dp-primary {
        background: #2563eb;
        color: #fff;
    }

    .dp-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .dp-danger {
        background: #dc2626;
        color: #fff;
    }

    .dp-table-wrap {
        width: 100%;
        overflow-x: auto;
        margin-top: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 7px;
    }

    .dp-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .dp-table th {
        padding: 12px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
        text-align: left;
        white-space: nowrap;
    }

    .dp-table td {
        padding: 11px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }

    .dp-table tr:last-child td {
        border-bottom: 0;
    }

    .dp-code {
        font-weight: 700;
        color: #1d4ed8 !important;
    }

    .dp-status {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .dp-active {
        color: #166534;
        background: #dcfce7;
    }

    .dp-inactive {
        color: #991b1b;
        background: #fee2e2;
    }

    .dp-actions {
        justify-content: flex-start;
        flex-wrap: nowrap;
    }

    .dp-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .dp-alert {
        padding: 12px 14px;
        border-radius: 7px;
        font-size: 12px;
    }

    .dp-success {
        color: #166534;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    .dp-error {
        color: #991b1b;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .dp-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 16px;
        color: #64748b;
        font-size: 11px;
    }

    .dp-pagination-links {
        display: flex;
        gap: 7px;
    }

    .dp-pagination-links a,
    .dp-pagination-links span {
        padding: 7px 11px;
        border: 1px solid #e5e7eb;
        border-radius: 5px;
        color: #475569;
        text-decoration: none;
    }

    @media (max-width: 600px) {
        .dp-panel {
            padding: 12px;
        }

        .dp-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .dp-search {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .dp-search input {
            grid-column: 1 / -1;
            width: 100%;
        }

        .dp-search button,
        .dp-search a,
        .dp-toolbar>a {
            width: 100%;
        }

        .dp-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .dp-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="dp-page">

    @if(session('success'))
    <div class="dp-alert dp-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="dp-alert dp-error">
        {{ session('error') }}
    </div>
    @endif

    <div class="dp-panel">

        <div class="dp-toolbar">

            <form
                method="GET"
                action="{{ route('discount-periods.index') }}"
                class="dp-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari kode potongan atau tipe periode...">

                <select name="status">
                    <option value="">Semua Status</option>
                    <option
                        value="active"
                        @selected(($filters['status'] ?? '' )==='active' )>
                        Aktif
                    </option>
                    <option
                        value="inactive"
                        @selected(($filters['status'] ?? '' )==='inactive' )>
                        Nonaktif
                    </option>
                </select>

                <button type="submit" class="dp-btn dp-primary">
                    Cari
                </button>

                <a
                    href="{{ route('discount-periods.index') }}"
                    class="dp-btn dp-secondary">
                    Reset
                </a>
            </form>

            @if(auth()->user()->hasPermission($config['module'], 'create'))
            <a
                href="{{ route('discount-periods.create') }}"
                class="dp-btn dp-primary">
                + Tambah
            </a>
            @endif

        </div>

        <div class="dp-table-wrap">

            <table class="dp-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>KODE POTONGAN</th>
                        <th>TIPE PERIODE</th>
                        <th>AKTIF</th>
                        <th>PRIORITAS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($records as $index => $record)
                    <tr>

                        <td>
                            {{ $records->firstItem() + $index }}
                        </td>

                        <td class="dp-code">
                            {{ $record->discount_code }}
                        </td>

                        <td>
                            {{ $record->period_type }}
                        </td>

                        <td>
                            @if($record->is_active)
                            <span class="dp-status dp-active">
                                Aktif
                            </span>
                            @else
                            <span class="dp-status dp-inactive">
                                Nonaktif
                            </span>
                            @endif
                        </td>

                        <td>
                            {{ $record->priority }}
                        </td>

                        <td>
                            <div class="dp-actions">

                                @if(auth()->user()->hasPermission($config['module'], 'update'))
                                <a
                                    href="{{ route('discount-periods.edit', $record->id) }}"
                                    class="dp-btn dp-secondary">
                                    Edit
                                </a>
                                @endif

                                @if(auth()->user()->hasPermission($config['module'], 'delete'))
                                <form
                                    method="POST"
                                    action="{{ route('discount-periods.destroy', $record->id) }}"
                                    onsubmit="return confirm('Hapus data potongan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="dp-btn dp-danger">
                                        Hapus
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="dp-empty">
                            Belum ada data Disk. Periode / Potongan.
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        @if($records->hasPages())
        <div class="dp-pagination">

            <span>
                Halaman {{ $records->currentPage() }}
                dari {{ $records->lastPage() }}
                · Total {{ $records->total() }} data
            </span>

            <div class="dp-pagination-links">

                @if($records->onFirstPage())
                <span>Sebelumnya</span>
                @else
                <a href="{{ $records->previousPageUrl() }}">
                    Sebelumnya
                </a>
                @endif

                @if($records->hasMorePages())
                <a href="{{ $records->nextPageUrl() }}">
                    Berikutnya
                </a>
                @else
                <span>Berikutnya</span>
                @endif

            </div>

        </div>
        @endif

    </div>

    <div>
        <a
            href="{{ route('module.show', 'master-data') }}"
            class="dp-btn dp-secondary">
            Tutup
        </a>
    </div>

</div>

@endsection