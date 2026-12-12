@extends('layouts.app')

@section('title', 'Grup Pelanggan | iPos Web')
@section('breadcrumb', 'Master Data / Grup Pelanggan')
@section('page_heading', 'Daftar Grup Pelanggan')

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

        <div class="mst-actions">

            @if(auth()->user()->hasPermission($config['module'], 'create'))
            <a href="{{ route('customer-groups.create') }}" class="mst-btn mst-primary">
                + Tambah Grup
            </a>
            @endif

            <a href="{{ route('module.show', 'master-data') }}" class="mst-btn mst-secondary">
                Tutup
            </a>

        </div>
    </div>

    <div class="mst-panel">

        <div class="mst-toolbar">
            <form method="GET" action="{{ route('customer-groups.index') }}" class="mst-search">

                <input
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari kode atau grup pelanggan...">

                <button type="submit" class="mst-btn mst-primary">
                    Cari
                </button>

                <a href="{{ route('customer-groups.index') }}" class="mst-btn mst-secondary">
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
                        <th>GRUP</th>
                        <th>POTONGAN</th>
                        <th>LEVEL HARGA</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($records as $index => $record)
                    <tr>

                        <td>
                            {{ $records->firstItem() + $index }}
                        </td>

                        <td class="mst-code">
                            {{ $record->code }}
                        </td>

                        <td>
                            <span class="mst-name">
                                {{ $record->group_name }}
                            </span>
                        </td>

                        <td>
                            {{ number_format((float) $record->discount, 2, ',', '.') }}
                        </td>

                        <td>
                            {{ $record->price_level }}
                        </td>

                        <td>
                            <div class="mst-actions">

                                @if(auth()->user()->hasPermission($config['module'], 'update'))
                                <a
                                    href="{{ route('customer-groups.edit', $record->id) }}"
                                    class="mst-btn mst-secondary">
                                    Edit
                                </a>
                                @endif

                                @if(auth()->user()->hasPermission($config['module'], 'delete'))
                                <form
                                    method="POST"
                                    action="{{ route('customer-groups.destroy', $record->id) }}"
                                    onsubmit="return confirm('Hapus grup pelanggan ini?')">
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
                        <td colspan="6">
                            <div class="mst-empty">
                                Belum ada data grup pelanggan.
                                Tambahkan grup pertama.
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