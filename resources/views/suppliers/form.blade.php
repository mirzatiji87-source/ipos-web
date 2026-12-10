@extends('layouts.app')

@php
    $editing = $supplier->exists;
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Supplier | iPos Web')
@section('breadcrumb', 'Master Data / Supplier / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', $editing ? 'Edit Supplier' : 'Tambah Supplier')

@section('content')

    <style>
        .supplier-form-panel {
            max-width: 1000px;
            margin: 0 auto;
            padding: 24px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .supplier-form-description {
            margin-bottom: 22px;
            color: #8291a3;
            font-size: 13px;
        }

        .supplier-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .supplier-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .supplier-field.full {
            grid-column: 1 / -1;
        }

        .supplier-field label {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }

        .supplier-field input,
        .supplier-field textarea {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #dce3ec;
            border-radius: 7px;
            background: white;
            color: #334155;
            font: inherit;
            font-size: 13px;
        }

        .supplier-field input:focus,
        .supplier-field textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .supplier-field textarea {
            resize: vertical;
            min-height: 90px;
        }

        .supplier-field-error {
            color: #dc2626;
            font-size: 11px;
        }

        .supplier-field-hint {
            color: #8291a3;
            font-size: 11px;
        }

        .supplier-currency {
            background: #f1f5f9 !important;
            color: #64748b !important;
            cursor: not-allowed;
        }

        .supplier-form-alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 7px;
            font-size: 12px;
        }

        .supplier-form-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            margin-top: 8px;
        }

        .supplier-form-actions button,
        .supplier-form-actions a {
            border: 0;
            border-radius: 7px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .supplier-save-btn {
            background: #2563eb;
            color: white;
        }

        .supplier-back-btn {
            background: #f1f5f9;
            color: #334155;
        }

        @media (max-width: 600px) {
            .supplier-form-panel {
                padding: 17px;
            }

            .supplier-form-grid {
                grid-template-columns: 1fr;
            }

            .supplier-field.full,
            .supplier-form-actions {
                grid-column: 1;
            }

            .supplier-form-actions {
                flex-direction: column-reverse;
            }

            .supplier-form-actions button,
            .supplier-form-actions a {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <div class="supplier-form-panel">

        <p class="supplier-form-description">
            Isi informasi Supplier sesuai data perusahaan.
        </p>

        @if($errors->any())
            <div class="supplier-form-alert">
                <strong>Periksa kembali input berikut:</strong>

                <ul style="padding-left: 18px; margin-top: 7px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $editing
        ? route('suppliers.update', $supplier)
        : route('suppliers.store') }}">
            @csrf

            @if($editing)
                @method('PUT')
            @endif

            <div class="supplier-form-grid">

                <div class="supplier-field">
                    <label for="code">Kode Supplier *</label>

                    <input id="code" name="code" type="text" maxlength="50" required
                        value="{{ old('code', $supplier->code ?? $nextCode) }}" placeholder="Contoh: SP0001">

                    <span class="supplier-field-hint">
                        Kode otomatis tersedia dan masih dapat diubah.
                    </span>

                    @error('code')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="currency">Mata Uang</label>

                    <input id="currency" type="text" value="IDR" readonly aria-readonly="true" class="supplier-currency">
                </div>

                <div class="supplier-field full">
                    <label for="name">Nama Supplier *</label>

                    <input id="name" name="name" type="text" maxlength="150" required
                        value="{{ old('name', $supplier->name) }}" placeholder="Masukkan nama Supplier">

                    @error('name')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field full">
                    <label for="address">Alamat</label>

                    <textarea id="address" name="address" maxlength="2000"
                        placeholder="Masukkan alamat Supplier...">{{ old('address', $supplier->address) }}</textarea>

                    @error('address')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="city">Kota</label>

                    <input id="city" name="city" type="text" maxlength="100" value="{{ old('city', $supplier->city) }}"
                        placeholder="Masukkan kota">

                    @error('city')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="province">Provinsi</label>

                    <input id="province" name="province" type="text" maxlength="100"
                        value="{{ old('province', $supplier->province) }}" placeholder="Masukkan provinsi">

                    @error('province')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="country">Negara</label>

                    <input id="country" name="country" type="text" maxlength="100"
                        value="{{ old('country', $supplier->country) }}" placeholder="Masukkan negara">

                    @error('country')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="postal_code">Kode Pos</label>

                    <input id="postal_code" name="postal_code" type="text" maxlength="20"
                        value="{{ old('postal_code', $supplier->postal_code) }}" placeholder="Kode pos">

                    @error('postal_code')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="phone">Telepon</label>

                    <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', $supplier->phone) }}"
                        placeholder="Nomor telepon">

                    @error('phone')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="fax">Fax</label>

                    <input id="fax" name="fax" type="text" maxlength="30" value="{{ old('fax', $supplier->fax) }}"
                        placeholder="Nomor fax">

                    @error('fax')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="email">Email</label>

                    <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $supplier->email) }}"
                        placeholder="supplier@email.com">

                    @error('email')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="contact">Kontak</label>

                    <input id="contact" name="contact" type="text" maxlength="100"
                        value="{{ old('contact', $supplier->contact) }}" placeholder="Nama kontak">

                    @error('contact')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="bank_account_number">No Rek.</label>

                    <input id="bank_account_number" name="bank_account_number" type="text" maxlength="100"
                        value="{{ old('bank_account_number', $supplier->bank_account_number) }}"
                        placeholder="Nomor rekening">

                    @error('bank_account_number')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="bank_account_owner">Rek. A/N</label>

                    <input id="bank_account_owner" name="bank_account_owner" type="text" maxlength="150"
                        value="{{ old('bank_account_owner', $supplier->bank_account_owner) }}"
                        placeholder="Nama pemilik rekening">

                    @error('bank_account_owner')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="bank_name">Bank</label>

                    <input id="bank_name" name="bank_name" type="text" maxlength="100"
                        value="{{ old('bank_name', $supplier->bank_name) }}" placeholder="Nama bank">

                    @error('bank_name')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="npwp">NPWP</label>

                    <input id="npwp" name="npwp" type="text" maxlength="40" value="{{ old('npwp', $supplier->npwp) }}"
                        placeholder="Nomor NPWP">

                    @error('npwp')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field">
                    <label for="due_days">Jatuh Tempo *</label>

                    <input id="due_days" name="due_days" type="number" min="0" max="3650" step="1" required
                        value="{{ old('due_days', $supplier->due_days ?? 0) }}">

                    <span class="supplier-field-hint">
                        0 = mengacu pada pengaturan.
                    </span>

                    @error('due_days')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-field full">
                    <label for="description">Keterangan</label>

                    <textarea id="description" name="description" maxlength="2000"
                        placeholder="Keterangan tambahan Supplier...">{{ old('description', $supplier->description) }}</textarea>

                    @error('description')
                        <span class="supplier-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="supplier-form-actions">
                    <a href="{{ route('suppliers.index') }}" class="supplier-back-btn">
                        Batal
                    </a>

                    <button type="submit" class="supplier-save-btn">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Supplier' }}
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection