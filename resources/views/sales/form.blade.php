@extends('layouts.app')

@php
$editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Sales | iPos Web')
@section('breadcrumb', 'Master Data / Sales / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit' : 'Tambah') . ' Sales')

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
                ? route('sales.update', $record->id)
                : route('sales.store') }}">
        @csrf

        @if($editing)
        @method('PUT')
        @endif

        <div class="mst-form-grid">

            {{-- Identitas Sales --}}
            <div class="mst-field">
                <label for="code">Kode Sales *</label>
                <input
                    id="code"
                    name="code"
                    type="text"
                    maxlength="30"
                    required
                    value="{{ old('code', $record->code) }}"
                    placeholder="Masukkan kode sales">
                @error('code')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="currency">Mata Uang</label>
                <input
                    id="currency"
                    type="text"
                    value="IDR"
                    readonly>
                <small>Mengikuti konfigurasi mata uang iPos saat ini.</small>
            </div>

            <div class="mst-field">
                <label for="name">Nama Sales *</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old('name', $record->name) }}"
                    placeholder="Masukkan nama sales">
                @error('name')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Alamat --}}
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
                <label for="city">Kota</label>
                <input
                    id="city"
                    name="city"
                    type="text"
                    maxlength="100"
                    value="{{ old('city', $record->city) }}"
                    placeholder="Masukkan kota">
                @error('city')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="province">Provinsi</label>
                <input
                    id="province"
                    name="province"
                    type="text"
                    maxlength="100"
                    value="{{ old('province', $record->province) }}"
                    placeholder="Masukkan provinsi">
                @error('province')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="country">Negara</label>
                <input
                    id="country"
                    name="country"
                    type="text"
                    maxlength="100"
                    value="{{ old('country', $record->country) }}"
                    placeholder="Masukkan negara">
                @error('country')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="postal_code">Kode Pos</label>
                <input
                    id="postal_code"
                    name="postal_code"
                    type="text"
                    maxlength="20"
                    value="{{ old('postal_code', $record->postal_code) }}"
                    placeholder="Masukkan kode pos">
                @error('postal_code')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Kontak --}}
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

            <div class="mst-field">
                <label for="contact">Kontak</label>
                <input
                    id="contact"
                    name="contact"
                    type="text"
                    maxlength="100"
                    value="{{ old('contact', $record->contact) }}"
                    placeholder="Masukkan nama kontak">
                @error('contact')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    maxlength="150"
                    value="{{ old('email', $record->email) }}"
                    placeholder="contoh@email.com">
                @error('email')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Informasi Rekening --}}
            <div class="mst-field">
                <label for="bank_account_number">No Rekening</label>
                <input
                    id="bank_account_number"
                    name="bank_account_number"
                    type="text"
                    maxlength="50"
                    value="{{ old('bank_account_number', $record->bank_account_number) }}"
                    placeholder="Masukkan nomor rekening">
                @error('bank_account_number')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="bank_account_owner">Pemilik Rekening</label>
                <input
                    id="bank_account_owner"
                    name="bank_account_owner"
                    type="text"
                    maxlength="150"
                    value="{{ old('bank_account_owner', $record->bank_account_owner) }}"
                    placeholder="Masukkan nama pemilik rekening">
                @error('bank_account_owner')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-field">
                <label for="bank_name">Bank</label>
                <input
                    id="bank_name"
                    name="bank_name"
                    type="text"
                    maxlength="100"
                    value="{{ old('bank_name', $record->bank_name) }}"
                    placeholder="Masukkan nama bank">
                @error('bank_name')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div class="mst-field">
                <label for="description">Keterangan</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="2000"
                    placeholder="Masukkan keterangan tambahan">{{ old('description', $record->description) }}</textarea>
                @error('description')
                <span class="mst-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mst-form-actions">

                <a href="{{ route('sales.index') }}" class="mst-back-btn">
                    Batal
                </a>

                <button type="submit" class="mst-save-btn">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan Sales' }}
                </button>

            </div>

        </div>
    </form>

</div>

@endsection