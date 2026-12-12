@extends('layouts.app')

@section('title', 'Sales | iPos Web')
@section('breadcrumb', 'Master Data / Sales')
@section('page_heading', 'Daftar Sales')

@section('content')

@include('partials.master-styles')

<div class="mst-page">

    @if(session('success'))
    <div class="mst-alert mst-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="mst-heading">
        <p>{{ $config['description'] }}</p>

        @if(auth()->user()->hasPermission($config['module'], 'create'))
        <a href="{{ route('sales.create') }}" class="mst-btn mst-primary">
            + Tambah Sales
        </a>
        @endif
    </div>

    <div class="mst-panel">

        <div class="mst-toolbar">
            <form method="GET" action="{{ route('sales.index') }}" class="mst-search">

                <input
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari kode, nama, kota, kontak, atau email...">

                <button type="submit" class="mst-btn mst-primary">
                    Cari
                </button>

                <a href="{{ route('sales.index') }}" class="mst-btn mst-secondary">
                    Reset
                </a>

            </form>
        </div>

        <div class="mst-table-wrap">
            <table class="mst-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>KODE</th>
                        <th>MATA UANG</th>
                        <th>NAMA</th>
                        <th>ALAMAT</th>
                        <th>KOTA</th>
                        <th>PROVINSI</th>
                        <th>NEGARA</th>
                        <th>KODE POS</th>
                        <th>TELEPON</th>
                        <th>FAX</th>
                        <th>KONTAK</th>
                        <th>EMAIL</th>
                        <th>NO REK</th>
                        <th>PEMILIK REK</th>
                        <th>BANK</th>
                        <th>KETERANGAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($records as $index => $record)
                    <tr>
                        <td>{{ $records->firstItem() + $index }}</td>

                        <td class="mst-code">
                            {{ $record->code }}
                        </td>

                        <td>{{ $record->currency }}</td>

                        <td>
                            <span class="mst-name">
                                {{ $record->name }}
                            </span>
                        </td>

                        <td>{{ $record->address ?: '-' }}</td>
                        <td>{{ $record->city ?: '-' }}</td>
                        <td>{{ $record->province ?: '-' }}</td>
                        <td>{{ $record->country ?: '-' }}</td>
                        <td>{{ $record->postal_code ?: '-' }}</td>
                        <td>{{ $record->phone ?: '-' }}</td>
                        <td>{{ $record->fax ?: '-' }}</td>
                        <td>{{ $record->contact ?: '-' }}</td>
                        <td>{{ $record->email ?: '-' }}</td>
                        <td>{{ $record->bank_account_number ?: '-' }}</td>
                        <td>{{ $record->bank_account_owner ?: '-' }}</td>
                        <td>{{ $record->bank_name ?: '-' }}</td>
                        <td>{{ $record->description ?: '-' }}</td>

                        <td>
                            <div class="mst-actions">

                                @if(auth()->user()->hasPermission($config['module'], 'update'))
                                <a
                                    href="{{ route('sales.edit', $record->id) }}"
                                    class="mst-btn mst-secondary">
                                    Edit
                                </a>
                                @endif

                                @if(auth()->user()->hasPermission($config['module'], 'delete'))
                                <form
                                    method="POST"
                                    action="{{ route('sales.destroy', $record->id) }}"
                                    onsubmit="return confirm('Hapus data Sales ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="mst-btn mst-danger">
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
                            <div class="mst-empty">
                                Belum ada data Sales. Tambahkan data pertama.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($records->hasPages())
        <div class="mst-pagination">

            <span>
                Halaman {{ $records->currentPage() }}
                dari {{ $records->lastPage() }}
                · Total {{ $records->total() }} data
            </span>

            <div class="mst-pagination-links">
                @if($records->onFirstPage())
                <span class="disabled">Sebelumnya</span>
                @else
                <a href="{{ $records->previousPageUrl() }}">Sebelumnya</a>
                @endif

                @if($records->hasMorePages())
                <a href="{{ $records->nextPageUrl() }}">Berikutnya</a>
                @else
                <span class="disabled">Berikutnya</span>
                @endif
            </div>

        </div>
        @endif

    </div>
</div>

@endsection