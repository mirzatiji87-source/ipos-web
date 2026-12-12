@extends('layouts.app')

@php
$editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' E-Money | iPos Web')
@section('breadcrumb', 'Master Data / E-Money / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit' : 'Tambah') . ' E-Money')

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
                ? route('e-money.update', $record->id)
                : route('e-money.store') }}">
        @csrf

        @if($editing)
        @method('PUT')
        @endif

        <div class="mst-form-grid">

            <div class="mst-field">
                <label for="code">Kode *</label>

                <input
                    id="code"
                    name="code"
                    type="text"
                    maxlength="30"
                    required
                    value="{{ old('code', $record->code) }}"
                    placeholder="Contoh: GOPAY">

                @error('code')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="description">Keterangan *</label>

                <input
                    id="description"
                    name="description"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('description', $record->description) }}"
                    placeholder="Contoh: PT Dompet Anak Bangsa">

                @error('description')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-form-actions">
                <a href="{{ route('e-money.index') }}" class="mst-back-btn">
                    Batal
                </a>

                <button type="submit" class="mst-save-btn">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan E-Money' }}
                </button>
            </div>

        </div>
    </form>

</div>

@endsection