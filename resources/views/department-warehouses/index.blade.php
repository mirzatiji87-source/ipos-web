@extends('layouts.app')

@section('title', 'Depart/Gudang | iPos Web')
@section('breadcrumb', 'Master Data / Depart/Gudang')
@section('page_heading', 'Daftar Depart/Gudang')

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
        <a href="{{ route('department-warehouses.create') }}" class="mst-btn mst-primary">
            + Tambah Depart/Gudang
        </a>
        @endif
    </div>

    <div class="mst-panel">

        <div class="mst-toolbar">
            <form method="GET" action="{{ route('department-warehouses.index') }}" class="mst-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari kode, fungsi, atau keterangan...">

                <button type="submit" class="mst-btn mst-primary">Cari</button>

                <a href="{{ route('department-warehouses.index') }}" class="mst-btn mst-secondary">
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
                        <th>FUNGSI</th>
                        <th>KETERANGAN</th>
                        <th>ALAMAT</th>
                        <th>TELEPON</th>
                        <th>FAX</th>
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

                        <td>
                            <span class="mst-name">{{ $record->function }}</span>
                        </td>

                        <td>{{ $record->description ?: '-' }}</td>

                        <td>{{ $record->address ?: '-' }}</td>

                        <td>{{ $record->phone ?: '-' }}</td>

                        <td>{{ $record->fax ?: '-' }}</td>

                        <td>
                            <div class="mst-actions">

                                @if(auth()->user()->hasPermission($config['module'], 'update'))
                                <a
                                    href="{{ route('department-warehouses.edit', $record->id) }}"
                                    class="mst-btn mst-secondary">
                                    Edit
                                </a>
                                @endif

                                @if(auth()->user()->hasPermission($config['module'], 'delete'))
                                <form
                                    method="POST"
                                    action="{{ route('department-warehouses.destroy', $record->id) }}"
                                    onsubmit="return confirm('Hapus data Depart/Gudang ini?')">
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
                        <td colspan="8">
                            <div class="mst-empty">
                                Belum ada data Depart/Gudang.
                                Tambahkan data pertama.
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