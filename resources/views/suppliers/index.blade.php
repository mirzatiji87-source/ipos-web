@extends('layouts.app')

@section('title', 'Supplier | iPos Web')
@section('breadcrumb', 'Master Data / Supplier')
@section('page_heading', 'Daftar Supplier')

@section('content')

    @php
        $currentSort = $filters['sort'] ?? 'code';
        $currentDirection = $filters['direction'] ?? 'asc';

        $columns = [
            'code' => 'KODE',
            'currency' => 'MATA UANG',
            'name' => 'NAMA',
            'address' => 'ALAMAT',
            'city' => 'KOTA',
            'province' => 'PROVINSI',
            'country' => 'NEGARA',
            'postal_code' => 'KODE POS',
        ];
    @endphp

    <style>
        .supplier-page {
            color: #334155;
            min-width: 0;
        }

        .supplier-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
        }

        .supplier-heading p {
            margin-top: 5px;
            color: #8291a3;
            font-size: 13px;
        }

        .supplier-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 0;
            border-radius: 7px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .supplier-primary {
            background: #2563eb;
            color: white;
        }

        .supplier-primary:hover {
            background: #1d4ed8;
        }

        .supplier-secondary {
            background: #eef2f7;
            color: #334155;
        }

        .supplier-danger {
            background: #fff1f2;
            color: #be123c;
        }

        .supplier-panel {
            overflow: hidden;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
        }

        .supplier-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .supplier-search {
            display: flex;
            flex: 1;
            flex-wrap: wrap;
            gap: 9px;
            min-width: 0;
        }

        .supplier-search input {
            flex: 1;
            width: 260px;
            max-width: 100%;
            min-width: 0;
            min-height: 39px;
            padding: 9px 11px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            font: inherit;
            font-size: 12px;
        }

        .supplier-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .supplier-table {
            width: 100%;
            min-width: 1750px;
            border-collapse: collapse;
            text-align: left;
        }

        .supplier-table th {
            padding: 13px;
            background: #f8fafc;
            color: #718096;
            font-size: 10px;
            white-space: nowrap;
        }

        .supplier-table th a {
            color: inherit;
            text-decoration: none;
        }

        .supplier-table th a:hover {
            color: #2563eb;
        }

        .supplier-table td {
            padding: 12px 13px;
            border-top: 1px solid #edf0f4;
            font-size: 12px;
            white-space: nowrap;
        }

        .supplier-table tbody tr:hover {
            background: #f8fbff;
        }

        .supplier-code {
            color: #64748b;
            font-size: 11px;
        }

        .supplier-name {
            font-weight: 600;
        }

        .supplier-description {
            display: block;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .supplier-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .supplier-actions form {
            margin: 0;
        }

        .supplier-actions button,
        .supplier-actions a {
            font-size: 11px;
        }

        .supplier-alert {
            margin-bottom: 16px;
            padding: 12px 15px;
            border-radius: 7px;
            font-size: 12px;
        }

        .supplier-success {
            color: #166534;
            background: #dcfce7;
        }

        .supplier-empty {
            padding: 45px 15px;
            color: #8291a3;
            text-align: center;
        }

        .supplier-pagination {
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

        .supplier-pagination-links {
            display: flex;
            gap: 7px;
        }

        .supplier-pagination-links a,
        .supplier-pagination-links span {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #334155;
            text-decoration: none;
        }

        .supplier-pagination-links .disabled {
            opacity: .4;
        }

        @media (max-width: 768px) {

            .supplier-toolbar,
            .supplier-search {
                flex-direction: column;
            }

            .supplier-search input {
                width: 100%;
            }

            .supplier-search .supplier-btn {
                width: 100%;
            }

            .supplier-heading {
                align-items: stretch;
            }

            .supplier-heading .supplier-btn {
                width: 100%;
            }

            .supplier-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="supplier-page">

        @if(session('success'))
            <div class="supplier-alert supplier-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="supplier-heading">
            <div>
                <p>Kelola data Supplier dan informasi kontak perusahaan.</p>
            </div>

            @if(auth()->user()->hasPermission('master-supplier', 'create'))
                <a href="{{ route('suppliers.create') }}" class="supplier-btn supplier-primary">
                    + Tambah Supplier
                </a>
            @endif
        </div>

        <div class="supplier-panel">

            <div class="supplier-toolbar">
                <form method="GET" action="{{ route('suppliers.index') }}" class="supplier-search">
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                        placeholder="Cari kode, nama, alamat, atau kota Supplier...">

                    <input type="hidden" name="sort" value="{{ $currentSort }}">
                    <input type="hidden" name="direction" value="{{ $currentDirection }}">

                    <button type="submit" class="supplier-btn supplier-primary">
                        Cari
                    </button>

                    <a href="{{ route('suppliers.index') }}" class="supplier-btn supplier-secondary">
                        Reset
                    </a>
                </form>
            </div>

            <div class="supplier-table-wrap">
                <table class="supplier-table">

                    <thead>
                        <tr>
                            <th>NO</th>

                            @foreach($columns as $key => $label)
                                                    <th>
                                                        <a href="{{ route('suppliers.index', array_merge(request()->query(), [
                                    'sort' => $key,
                                    'direction' => ($currentSort === $key && $currentDirection === 'asc')
                                        ? 'desc'
                                        : 'asc',
                                ])) }}">
                                                            {{ $label }}

                                                            @if($currentSort === $key)
                                                                {{ $currentDirection === 'asc' ? '↑' : '↓' }}
                                                            @endif
                                                        </a>
                                                    </th>
                            @endforeach

                            <th>TELEPON</th>
                            <th>FAX</th>
                            <th>KONTAK</th>
                            <th>EMAIL</th>
                            <th>NO REK.</th>
                            <th>PEMILIK REK.</th>
                            <th>BANK</th>
                            <th>KETERANGAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $index => $supplier)
                            <tr>
                                <td>
                                    {{ $suppliers->firstItem() + $index }}
                                </td>

                                <td class="supplier-code">
                                    {{ $supplier->code }}
                                </td>

                                <td>{{ $supplier->currency }}</td>

                                <td>
                                    <span class="supplier-name">
                                        {{ $supplier->name }}
                                    </span>
                                </td>

                                <td>{{ $supplier->address ?: '-' }}</td>
                                <td>{{ $supplier->city ?: '-' }}</td>
                                <td>{{ $supplier->province ?: '-' }}</td>
                                <td>{{ $supplier->country ?: '-' }}</td>
                                <td>{{ $supplier->postal_code ?: '-' }}</td>
                                <td>{{ $supplier->phone ?: '-' }}</td>
                                <td>{{ $supplier->fax ?: '-' }}</td>
                                <td>{{ $supplier->contact ?: '-' }}</td>
                                <td>{{ $supplier->email ?: '-' }}</td>
                                <td>{{ $supplier->bank_account_number ?: '-' }}</td>
                                <td>{{ $supplier->bank_account_owner ?: '-' }}</td>
                                <td>{{ $supplier->bank_name ?: '-' }}</td>

                                <td>
                                    <span class="supplier-description">
                                        {{ $supplier->description ?: '-' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="supplier-actions">

                                        @if(auth()->user()->hasPermission('master-supplier', 'update'))
                                            <a href="{{ route('suppliers.edit', $supplier) }}"
                                                class="supplier-btn supplier-secondary">
                                                Edit
                                            </a>
                                        @endif

                                        @if(auth()->user()->hasPermission('master-supplier', 'delete'))
                                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}"
                                                onsubmit="return confirm('Hapus Supplier ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="supplier-btn supplier-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="18">
                                    <div class="supplier-empty">
                                        Belum ada data Supplier. Tambahkan Supplier pertama.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if($suppliers->hasPages())
                <div class="supplier-pagination">

                    <span>
                        Halaman {{ $suppliers->currentPage() }}
                        dari {{ $suppliers->lastPage() }}
                        · Total {{ $suppliers->total() }} Supplier
                    </span>

                    <div class="supplier-pagination-links">
                        @if($suppliers->onFirstPage())
                            <span class="disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $suppliers->previousPageUrl() }}">
                                Sebelumnya
                            </a>
                        @endif

                        @if($suppliers->hasMorePages())
                            <a href="{{ $suppliers->nextPageUrl() }}">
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