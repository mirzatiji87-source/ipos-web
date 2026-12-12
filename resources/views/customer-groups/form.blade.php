@extends('layouts.app')

@php
$editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Grup Pelanggan | iPos Web')
@section('breadcrumb', 'Master Data / Grup Pelanggan / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit' : 'Tambah') . ' Grup Pelanggan')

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
                ? route('customer-groups.update', $record->id)
                : route('customer-groups.store') }}">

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
                    placeholder="Contoh: BRONZE">

                @error('code')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="group_name">Grup *</label>

                <input
                    id="group_name"
                    name="group_name"
                    type="text"
                    maxlength="100"
                    required
                    value="{{ old('group_name', $record->group_name) }}"
                    placeholder="Contoh: Bronze">

                @error('group_name')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="discount">Potongan *</label>

                <input
                    id="discount"
                    name="discount"
                    type="number"
                    min="0"
                    max="999999.99"
                    step="0.01"
                    required
                    value="{{ old('discount', $record->discount ?? '0.00') }}"
                    placeholder="Contoh: 6.00">

                @error('discount')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="price_level">Level Harga *</label>

                <input
                    id="price_level"
                    name="price_level"
                    type="number"
                    min="1"
                    max="255"
                    step="1"
                    required
                    value="{{ old('price_level', $record->price_level ?? 1) }}"
                    placeholder="Contoh: 1">

                @error('price_level')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-form-actions">

                <a href="{{ route('customer-groups.index') }}" class="mst-back-btn">
                    Batal
                </a>

                <button type="submit" class="mst-save-btn">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan Grup' }}
                </button>

            </div>

        </div>

    </form>

</div>

@endsection