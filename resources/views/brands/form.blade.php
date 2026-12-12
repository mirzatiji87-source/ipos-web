@extends('layouts.app')

@php
$editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Merk | iPos Web')
@section('breadcrumb', 'Master Data / Merk / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit' : 'Tambah') . ' Merk')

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

    <form
        method="POST"
        action="{{ $editing
                ? route('brands.update', $record->id)
                : route('brands.store') }}">
        @csrf

        @if($editing)
        @method('PUT')
        @endif

        <div class="mst-form-grid">

            <div class="mst-field">
                <label for="name">Merk *</label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="100"
                    required
                    value="{{ old('name', $record->name) }}"
                    placeholder="Masukkan nama merk">

                @error('name')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="description">Keterangan</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="2000"
                    placeholder="Masukkan keterangan merk">{{ old('description', $record->description) }}</textarea>

                @error('description')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-form-actions">

                <a href="{{ route('brands.index') }}" class="mst-back-btn">
                    Batal
                </a>

                <button type="submit" class="mst-save-btn">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan Merk' }}
                </button>

            </div>

        </div>
    </form>

</div>

@endsection