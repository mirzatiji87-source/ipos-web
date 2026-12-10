@extends('layouts.app')

@section('title', $config['title'] . ' | iPos Web')
@section('breadcrumb', 'Master Data / ' . $config['title'])
@section('page_heading', 'Daftar ' . $config['title'])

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
                <a href="{{ route($config['route'] . '.create') }}" class="mst-btn mst-primary">
                    + Tambah {{ $config['title'] }}
                </a>
            @endif
        </div>

        <div class="mst-panel">

            <div class="mst-toolbar">
                <form method="GET" action="{{ route($config['route'] . '.index') }}" class="mst-search">
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                        placeholder="Cari kode atau nama {{ strtolower($config['title']) }}...">

                    <button type="submit" class="mst-btn mst-primary">
                        Cari
                    </button>

                    <a href="{{ route($config['route'] . '.index') }}" class="mst-btn mst-secondary">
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
                            <th>NAMA</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($records as $index => $record)
                            <tr>
                                <td>{{ $records->firstItem() + $index }}</td>

                                <td class="mst-code">{{ $record->code }}</td>

                                <td>
                                    <span class="mst-name">{{ $record->name }}</span>
                                </td>

                                <td>
                                    <div class="mst-actions">

                                        @if(auth()->user()->hasPermission($config['module'], 'update'))
                                            <a href="{{ route($config['route'] . '.edit', $record->id) }}"
                                                class="mst-btn mst-secondary">
                                                Edit
                                            </a>
                                        @endif

                                        @if(auth()->user()->hasPermission($config['module'], 'delete'))
                                            <form method="POST" action="{{ route($config['route'] . '.destroy', $record->id) }}"
                                                onsubmit="return confirm('Hapus {{ $config['title'] }} ini?')">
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
                                <td colspan="4">
                                    <div class="mst-empty">
                                        Belum ada data {{ strtolower($config['title']) }}. Tambahkan data pertama.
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
