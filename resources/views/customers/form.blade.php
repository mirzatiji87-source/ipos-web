@extends('layouts.app')

@php
    $editing = $customer->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Pelanggan | iPos Web')
@section('breadcrumb', 'Master Data / Pelanggan / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', $editing ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')

    @include('partials.master-styles')

    <div class="mst-form-panel">

        <p class="mst-form-description">
            Isi informasi Pelanggan sesuai data yang dimiliki.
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
        ? route('customers.update', $customer->id)
        : route('customers.store') }}">
            @csrf

            @if($editing)
                @method('PUT')
            @endif

            <div class="mst-form-grid">

                <div class="mst-field">
                    <label for="code">Kode Pelanggan *</label>

                    <input id="code" name="code" type="text" maxlength="50" required
                        value="{{ old('code', $customer->code ?? $nextCode) }}" placeholder="Contoh: PL0001">

                    <span class="mst-field-hint">
                        Kode otomatis tersedia dan masih dapat diubah.
                    </span>

                    @error('code')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="name">Nama Pelanggan *</label>

                    <input id="name" name="name" type="text" maxlength="150" required
                        value="{{ old('name', $customer->name) }}" placeholder="Masukkan nama Pelanggan">

                    @error('name')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field full">
                    <label for="address">Alamat</label>

                    <textarea id="address" name="address" maxlength="2000"
                        placeholder="Masukkan alamat Pelanggan...">{{ old('address', $customer->address) }}</textarea>

                    @error('address')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="city">Kota</label>

                    <input id="city" name="city" type="text" maxlength="100" value="{{ old('city', $customer->city) }}"
                        placeholder="Masukkan kota">

                    @error('city')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="province">Provinsi</label>

                    <input id="province" name="province" type="text" maxlength="100"
                        value="{{ old('province', $customer->province) }}" placeholder="Masukkan provinsi">

                    @error('province')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="country">Negara</label>

                    <input id="country" name="country" type="text" maxlength="100"
                        value="{{ old('country', $customer->country) }}" placeholder="Masukkan negara">

                    @error('country')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="postal_code">Kode Pos</label>

                    <input id="postal_code" name="postal_code" type="text" maxlength="20"
                        value="{{ old('postal_code', $customer->postal_code) }}" placeholder="Kode pos">

                    @error('postal_code')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="phone">Telepon</label>

                    <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', $customer->phone) }}"
                        placeholder="Nomor telepon">

                    @error('phone')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="email">Email</label>

                    <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $customer->email) }}"
                        placeholder="pelanggan@email.com">

                    @error('email')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="contact">Kontak</label>

                    <input id="contact" name="contact" type="text" maxlength="100"
                        value="{{ old('contact', $customer->contact) }}" placeholder="Nama kontak">

                    @error('contact')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field">
                    <label for="npwp">NPWP</label>

                    <input id="npwp" name="npwp" type="text" maxlength="40" value="{{ old('npwp', $customer->npwp) }}"
                        placeholder="Nomor NPWP">

                    @error('npwp')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-field full">
                    <label for="description">Keterangan</label>

                    <textarea id="description" name="description" maxlength="2000"
                        placeholder="Keterangan tambahan Pelanggan...">{{ old('description', $customer->description) }}</textarea>

                    @error('description')
                        <span class="mst-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mst-form-actions">
                    <a href="{{ route('customers.index') }}" class="mst-back-btn">
                        Batal
                    </a>

                    <button type="submit" class="mst-save-btn">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection
