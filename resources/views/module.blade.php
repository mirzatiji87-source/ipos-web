
@extends('layouts.app')

@section('title', $module['title'] . ' | iPos Web')
@section('breadcrumb', $module['title'])
@section('page_heading', $module['title'])

@section('content')

    <p class="page-description">
        {{ $module['description'] }}
    </p>

    <h2 class="section-title">Daftar Menu</h2>

    <div class="feature-list">

        @foreach($module['items'] as $index => $item)

            <div class="feature-item"
                 id="feature-{{ $index }}">

                {{ $item }}

                <small>
                    Antarmuka dalam tahap pengembangan
                </small>

            </div>

        @endforeach

    </div>

    <div class="notice">
        Halaman ini merupakan kerangka antarmuka.
        Fungsi masing-masing menu akan direplikasi secara bertahap
        berdasarkan aplikasi desktop iPos.
    </div>

@endsection
