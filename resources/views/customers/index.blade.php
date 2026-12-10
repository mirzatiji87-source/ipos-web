@extends('layouts.app')

@section('title', 'Pelanggan | iPos Web')
@section('breadcrumb', 'Master Data / Pelanggan')
@section('page_heading', 'Daftar Pelanggan')

@section('content')

    @php
        $currentSort = $filters['sort'] ?? 'code';
        $currentDirection = $filters['direction'] ?? 'asc';

        $columns = [
            'code' => 'KODE',
            'name' => 'NAMA',
            'address' => 'ALAMAT',
            'city' => 'KOTA',
            'province' => 'PROVINSI',
            'phone' => 'TELEPON',
            'email' => 'EMAIL',
            'contact' => 'KONTAK',
        ];
    @endphp

    @include('partials.master-styles')

    <div class="mst-page">

        @if(session('success'))
            <div class="mst-alert mst-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="mst-heading">
            <p>Kelola data Pelanggan dan informasi kontaknya.</p>

            @if(auth()->user()->hasPermission('master-customer', 'create'))
                <a href="{{ route('customers.create') }}" class="mst-btn mst-primary">
                    + Tambah Pelanggan
                </a>
            @endif
        </div>

        <div class="mst-panel">

            <div class="mst-toolbar">
                <form method="GET" action="{{ route('customers.index') }}" class="mst-search">
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                        placeholder="Cari kode, nama, alamat, kota, atau telepon Pelanggan...">

                    <input type="hidden" name="sort" value="{{ $currentSort }}">
                    <input type="hidden" name="direction" value="{{ $currentDirection }}">

                    <button type="submit" class="mst-btn mst-primary">
                        Cari
                    </button>

                    <a href="{{ route('customers.index') }}" class="mst-btn mst-secondary">
                        Reset
                    </a>
                </form>
            </div>

            <div class="mst-table-wrap">
                <table class="mst-table" style="min-width: 1100px;">

                    <thead>
                        <tr>
                            <th>NO</th>

                            @foreach($columns as $key => $label)
                                <th>
                                    <a href="{{ route('customers.index', array_merge(request()->query(), [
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

                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $index => $customer)
                            <tr>
                                <td>{{ $customers->firstItem() + $index }}</td>

                                <td class="mst-code">{{ $customer->code }}</td>

                                <td>
                                    <span class="mst-name">{{ $customer->name }}</span>
                                </td>

                                <td>{{ $customer->address ?: '-' }}</td>
                                <td>{{ $customer->city ?: '-' }}</td>
                                <td>{{ $customer->province ?: '-' }}</td>
                                <td>{{ $customer->phone ?: '-' }}</td>
                                <td>{{ $customer->email ?: '-' }}</td>
                                <td>{{ $customer->contact ?: '-' }}</td>

                                <td>
                                    <div class="mst-actions">

                                        @if(auth()->user()->hasPermission('master-customer', 'update'))
                                            <a href="{{ route('customers.edit', $customer->id) }}"
                                                class="mst-btn mst-secondary">
                                                Edit
                                            </a>
                                        @endif

                                        @if(auth()->user()->hasPermission('master-customer', 'delete'))
                                            <form method="POST" action="{{ route('customers.destroy', $customer->id) }}"
                                                onsubmit="return confirm('Hapus Pelanggan ini?')">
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
                                <td colspan="10">
                                    <div class="mst-empty">
                                        Belum ada data Pelanggan. Tambahkan Pelanggan pertama.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if($customers->hasPages())
                <div class="mst-pagination">

                    <span>
                        Halaman {{ $customers->currentPage() }}
                        dari {{ $customers->lastPage() }}
                        · Total {{ $customers->total() }} Pelanggan
                    </span>

                    <div class="mst-pagination-links">
                        @if($customers->onFirstPage())
                            <span class="disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $customers->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        @if($customers->hasMorePages())
                            <a href="{{ $customers->nextPageUrl() }}">Berikutnya</a>
                        @else
                            <span class="disabled">Berikutnya</span>
                        @endif
                    </div>

                </div>
            @endif

        </div>
    </div>

@endsection
