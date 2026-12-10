@extends('layouts.app')

@php
    $editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' ' . $config['title'] . ' | iPos Web')
@section('breadcrumb', 'Master Data / ' . $config['title'] . ' / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit ' : 'Tambah ') . $config['title'])

@section('content')

    @include('partials.master-styles')

    <div class="mst-form-panel">

        <p class="mst-form-description">
            {{ $config['description'] }}
        </p>

        @if($errors->any())
            <div class="mst-form-alert">
                <strong>Periksa kembali input berikut:</strong>

                <ul style="padding-left: 18px; margin-top: 7px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $editing
        ? route($config['route'] . '.update', $record->id)
        : route($config['route'] . '.store') }}">
            @csrf

            @if($editing)
                @method('PUT')
            @endif

            <div class="mst-form-grid">

                <div class="mst-field">
                    <label for="code">Kode {{ $config['title'] }} *</label>

                    <input id="code" name="code" type="text" maxlength="30" required
                        value="{{ old('code', $record->code) }}" placeholder="{{ $config['code_hint'] }}">

                    @error('code')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="name">Nama {{ $config['title'] }} *</label>

                    <input id="name" name="name" type="text" maxlength="100" required
                        value="{{ old('name', $record->name) }}" placeholder="Masukkan nama {{ strtolower($config['title']) }}">

                    @error('name')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-form-actions">
                    <a href="{{ route($config['route'] . '.index') }}" class="mst-back-btn">
                        Batal
                    </a>

                    <button type="submit" class="mst-save-btn">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan ' . $config['title'] }}
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection
