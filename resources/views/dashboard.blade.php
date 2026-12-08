
@extends('layouts.app')

@section('title', 'Dashboard | iPos Web')
@section('breadcrumb', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')

    <div class="panel">
        <p style="font-size:11px;color:#6b8db5;font-weight:600;letter-spacing:1px;">
            IPOS MANAGEMENT SYSTEM
        </p>

        <h2 style="margin-top:12px;font-size:23px;">
            Selamat Datang di iPos Web
        </h2>

        <p class="page-description">
            Sistem manajemen toko berbasis web yang dikembangkan
            berdasarkan aplikasi iPos 4.0.
        </p>

        <div class="notice">
            Tahap pengembangan saat ini berfokus pada reproduksi
            antarmuka dan navigasi aplikasi desktop.
        </div>
    </div>

    <h2 class="section-title">Modul Aplikasi</h2>

    <div class="card-grid">

        @foreach(config('ipos', []) as $slug => $module)

            <a href="{{ route('module.show', $slug) }}"
               class="module-card">

                <h3>{{ $module['title'] }}</h3>

                <p>{{ $module['description'] }}</p>

                <p style="margin-top:13px;color:#2563eb;">
                    {{ count($module['items']) }} menu tersedia →
                </p>

            </a>

        @endforeach

    </div>

    <h2 class="section-title">Informasi Sistem</h2>

    <div class="panel">
        <p style="font-size:13px;margin-bottom:12px;">
            Status Pengembangan
        </p>

        <p style="font-size:12px;color:#718096;">
            Tampilan dan navigasi sedang dibangun.
            Integrasi database belum dimulai.
        </p>
    </div>

@endsection
