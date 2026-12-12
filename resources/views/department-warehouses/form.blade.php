@extends('layouts.app')

@php
$editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Depart/Gudang | iPos Web')
@section('breadcrumb', 'Master Data / Depart/Gudang / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit' : 'Tambah') . ' Depart/Gudang')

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
                ? route('department-warehouses.update', $record->id)
                : route('department-warehouses.store') }}">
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
                    placeholder="Masukkan kode">
                @error('code')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="function">Fungsi *</label>
                <input
                    id="function"
                    name="function"
                    type="text"
                    maxlength="100"
                    required
                    value="{{ old('function', $record->function) }}"
                    placeholder="Contoh: Gudang Utama">
                @error('function')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="description">Keterangan</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="2000"
                    placeholder="Masukkan keterangan">{{ old('description', $record->description) }}</textarea>
                @error('description')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="address">Alamat</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    maxlength="2000"
                    placeholder="Masukkan alamat">{{ old('address', $record->address) }}</textarea>
                @error('address')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="phone">Telepon</label>
                <input
                    id="phone"
                    name="phone"
                    type="text"
                    maxlength="30"
                    value="{{ old('phone', $record->phone) }}"
                    placeholder="Masukkan nomor telepon">
                @error('phone')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="fax">Fax</label>
                <input
                    id="fax"
                    name="fax"
                    type="text"
                    maxlength="30"
                    value="{{ old('fax', $record->fax) }}"
                    placeholder="Masukkan nomor fax">
                @error('fax')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-form-actions">

                <a href="{{ route('department-warehouses.index') }}" class="mst-back-btn">
                    Batal
                </a>

                <button type="submit" class="mst-save-btn">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan Depart/Gudang' }}
                </button>

            </div>

        </div>
    </form>

</div>

@endsection