@extends('layouts.app')

@php
$editing = $record->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Disk. Periode | iPos Web')
@section('breadcrumb', 'Master Data / Disk. Periode / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', ($editing ? 'Edit' : 'Tambah') . ' Disk. Periode / Potongan')

@section('content')

@include('partials.master-styles')

<style>
    .dp-form-panel {
        max-width: 760px;
        padding: 22px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
    }

    .dp-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .dp-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .dp-field label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }

    .dp-field input,
    .dp-field select {
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 9px 11px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
    }

    .dp-field input:focus,
    .dp-field select:focus {
        outline: none;
        border-color: #2563eb;
    }

    .dp-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 40px;
        font-size: 13px;
        color: #374151;
    }

    .dp-checkbox input {
        width: 17px;
        height: 17px;
        accent-color: #2563eb;
    }

    .dp-field-error {
        font-size: 11px;
        color: #dc2626;
    }

    .dp-form-alert {
        margin-bottom: 18px;
        padding: 12px;
        background: #fee2e2;
        border: 1px solid #fecaca;
        border-radius: 7px;
        color: #991b1b;
        font-size: 12px;
    }

    .dp-form-actions {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 8px;
    }

    .dp-form-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 9px 16px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .dp-save {
        color: white;
        background: #2563eb;
    }

    .dp-cancel {
        color: #374151;
        background: #e5e7eb;
    }

    @media (max-width: 600px) {
        .dp-form-panel {
            padding: 15px;
        }

        .dp-form-grid {
            grid-template-columns: 1fr;
        }

        .dp-form-actions {
            grid-column: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .dp-form-actions a,
        .dp-form-actions button {
            width: 100%;
        }
    }
</style>

<div class="dp-form-panel">

    <p style="margin-bottom:18px; font-size:12px; color:#64748b;">
        Pengaturan kode potongan dan periode diskon.
    </p>

    @if($errors->any())
    <div class="dp-form-alert">

        <strong>Periksa kembali input berikut:</strong>

        <ul style="padding-left:18px; margin-top:7px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
    @endif

    <form
        method="POST"
        action="{{ $editing
            ? route('discount-periods.update', $record->id)
            : route('discount-periods.store') }}">

        @csrf

        @if($editing)
        @method('PUT')
        @endif

        <div class="dp-form-grid">

            <div class="dp-field">
                <label for="discount_code">
                    Kode Potongan *
                </label>

                <input
                    id="discount_code"
                    name="discount_code"
                    type="text"
                    maxlength="30"
                    required
                    value="{{ old('discount_code', $record->discount_code) }}"
                    placeholder="Contoh: DISKON01">

                @error('discount_code')
                <span class="dp-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="dp-field">
                <label for="period_type">
                    Tipe Periode *
                </label>

                <input
                    id="period_type"
                    name="period_type"
                    type="text"
                    maxlength="50"
                    required
                    value="{{ old('period_type', $record->period_type) }}"
                    placeholder="Masukkan tipe periode">

                @error('period_type')
                <span class="dp-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="dp-field">
                <label for="priority">
                    Prioritas *
                </label>

                <input
                    id="priority"
                    name="priority"
                    type="number"
                    min="1"
                    max="2147483647"
                    step="1"
                    required
                    value="{{ old('priority', $record->priority ?? 1) }}">

                @error('priority')
                <span class="dp-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="dp-field">
                <label>Status</label>

                <label class="dp-checkbox">
                    <input
                        type="hidden"
                        name="is_active"
                        value="0">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked((bool) old('is_active', $record->is_active))
                    >

                    Aktif
                </label>

                @error('is_active')
                <span class="dp-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="dp-form-actions">

                <a
                    href="{{ route('discount-periods.index') }}"
                    class="dp-form-btn dp-cancel">
                    Batal
                </a>

                <button
                    type="submit"
                    class="dp-form-btn dp-save">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan Potongan' }}
                </button>

            </div>

        </div>

    </form>

</div>

@endsection