@extends('layouts.app')

@section('title', $module['title'] . ' | iPos Web')
@section('breadcrumb', $module['title'])
@section('page_heading', $module['title'])

@section('content')

    <style>
        .feature-link {
            display: block;
            color: inherit;
            text-decoration: none;
            transition: background .2s ease;
        }

        .feature-link:hover {
            background: #f1f5f9;
        }
    </style>

    <p class="page-description">
        {{ $module['description'] }}
    </p>

    <h2 class="section-title">Daftar Menu</h2>

    <div class="feature-list">

        @foreach($module['items'] as $index => $item)

            @php
                $link = (config('ipos_links', []))[
                    request()->route('slug') . '|' . $item
                ] ?? null;
            @endphp

            @if($link && auth()->user()->hasPermission($link['permission'], 'view'))

                <a href="{{ route($link['route']) }}" class="feature-item feature-link" id="feature-{{ $index }}">

                    {{ $item }}

                    <small>
                        Buka halaman {{ $item }}
                    </small>
                </a>

            @else

                <div class="feature-item" id="feature-{{ $index }}">
                    {{ $item }}

                    <small>
                        Antarmuka dalam tahap pengembangan
                    </small>
                </div>

            @endif

        @endforeach
    </div>

    <div class="notice">
        Halaman ini merupakan kerangka antarmuka.
        Fungsi masing-masing menu akan direplikasi secara bertahap
        berdasarkan aplikasi desktop iPos.
    </div>

@endsection