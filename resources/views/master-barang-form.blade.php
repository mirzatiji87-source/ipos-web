@extends('layouts.app')

@php
    $editing = $item->exists;

    $minStockRaw = old('min_stock', $item->min_stock ?? '0');

    $minStockValue = $minStockRaw === ''
        ? ''
        : rtrim(
            rtrim(number_format((float) $minStockRaw, 3, '.', ''), '0'),
            '.'
        );
@endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Barang | iPos Web')
@section('breadcrumb', 'Master Data / Barang / ' . ($editing ? 'Edit' : 'Tambah'))
@section('page_heading', $editing ? 'Edit Barang' : 'Tambah Barang')

@section('content')

    <style>
        .form-panel {
            max-width: 900px;
            margin: 0 auto;
            padding: 24px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .form-description {
            margin-bottom: 22px;
            color: #8291a3;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }

        .field input,
        .field select,
        .field textarea {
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

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .field input[readonly] {
            background: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
        }

        .field textarea {
            resize: vertical;
            min-height: 90px;
        }

        .field-error {
            color: #dc2626;
            font-size: 11px;
        }

        .checkbox-field {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
        }

        .checkbox-field label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #475569;
        }

        .form-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            margin-top: 8px;
        }

        .form-actions button,
        .form-actions a {
            border: 0;
            border-radius: 7px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .save-btn {
            background: #2563eb;
            color: white;
        }

        .back-btn {
            background: #f1f5f9;
            color: #334155;
        }

        .form-alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 7px;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .form-panel {
                padding: 17px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full,
            .form-actions {
                grid-column: 1;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions button,
            .form-actions a {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <div class="form-panel">

        <p class="form-description">
            Isi informasi dasar barang sesuai data produk toko.
        </p>

        @if($errors->any())
            <div class="form-alert">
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
                ? route('master-barang.update', $item)
                : route('master-barang.store') }}"
        >
            @csrf

            @if($editing)
                @method('PUT')
            @endif

            <div class="form-grid">

                <div class="field">
                    <label for="item_type">Tipe Item *</label>

                    <select id="item_type" name="item_type" required>
                        @foreach(\App\Models\Item::TYPES as $code => $label)
                            <option
                                value="{{ $code }}"
                                @selected(old('item_type', $item->item_type ?? 'INV') === $code)
                            >
                                {{ $label }} ({{ $code }})
                            </option>
                        @endforeach
                    </select>

                    @error('item_type')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="code">Kode Item *</label>

                    <input
                        id="code"
                        name="code"
                        type="text"
                        maxlength="50"
                        required
                        value="{{ old('code', $item->code) }}"
                        placeholder="Contoh: BRG-001"
                    >

                    @error('code')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field full">
                    <label for="name">Nama Item *</label>

                    <input
                        id="name"
                        name="name"
                        type="text"
                        maxlength="150"
                        required
                        value="{{ old('name', $item->name) }}"
                        placeholder="Masukkan nama barang"
                    >

                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="category">Jenis / Kategori</label>

                    <input
                        id="category"
                        name="category"
                        type="text"
                        maxlength="100"
                        value="{{ old('category', $item->category) }}"
                        placeholder="Contoh: MKN"
                    >

                    @error('category')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="brand">Merek</label>

                    <input
                        id="brand"
                        name="brand"
                        type="text"
                        maxlength="100"
                        value="{{ old('brand', $item->brand) }}"
                        placeholder="Masukkan merek"
                    >

                    @error('brand')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="currency">Mata Uang *</label>

                    <input
                        id="currency"
                        name="currency"
                        type="text"
                        value="IDR"
                        readonly
                        aria-readonly="true"
                    >
                </div>

                <div class="field">
                    <label for="base_unit">Satuan Dasar *</label>

                    <input
                        id="base_unit"
                        name="base_unit"
                        type="text"
                        maxlength="30"
                        required
                        value="{{ old('base_unit', $item->base_unit) }}"
                        placeholder="Contoh: PCS, BOX, PACK"
                    >

                    @error('base_unit')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="barcode">Barcode</label>

                    <input
                        id="barcode"
                        name="barcode"
                        type="text"
                        maxlength="100"
                        value="{{ old('barcode', $item->barcode) }}"
                        placeholder="Nomor barcode"
                    >

                    @error('barcode')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="rack">Rak</label>

                    <input
                        id="rack"
                        name="rack"
                        type="text"
                        maxlength="60"
                        value="{{ old('rack', $item->rack) }}"
                        placeholder="Kode atau lokasi rak"
                    >
                </div>

                <div class="field">
                    <label for="warehouse">Dept / Gudang</label>

                    <input
                        id="warehouse"
                        name="warehouse"
                        type="text"
                        maxlength="60"
                        value="{{ old('warehouse', $item->warehouse) }}"
                        placeholder="Contoh: UTM"
                    >
                </div>

                <div class="field">
                    <label for="cost_price">Harga Pokok *</label>

                    <input
                        id="cost_price"
                        name="cost_price"
                        type="number"
                        min="0"
                        step="0.01"
                        required
                        value="{{ old('cost_price', $item->cost_price ?? '0.00') }}"
                    >

                    @error('cost_price')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="selling_price">Harga Jual *</label>

                    <input
                        id="selling_price"
                        name="selling_price"
                        type="number"
                        min="0"
                        step="0.01"
                        required
                        value="{{ old('selling_price', $item->selling_price ?? '0.00') }}"
                    >

                    @error('selling_price')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="min_stock">Stok Minimum *</label>

                    <input
                        id="min_stock"
                        name="min_stock"
                        type="number"
                        min="0"
                        step="0.001"
                        required
                        value="{{ $minStockValue }}"
                    >

                    @error('min_stock')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field full">
                    <label>Status dan Pengaturan Item</label>

                    <div class="checkbox-field">
                        <label>
                            <input type="hidden" name="is_for_sale" value="0">

                            <input
                                type="checkbox"
                                name="is_for_sale"
                                value="1"
                                @checked((bool) old('is_for_sale', $item->is_for_sale ?? true))
                            >

                            Masih dijual
                        </label>

                        <label>
                            <input type="hidden" name="has_serial" value="0">

                            <input
                                type="checkbox"
                                name="has_serial"
                                value="1"
                                @checked((bool) old('has_serial', $item->has_serial ?? false))
                            >

                            Menggunakan serial
                        </label>

                        <label>
                            <input type="hidden" name="earns_points" value="0">

                            <input
                                type="checkbox"
                                name="earns_points"
                                value="1"
                                @checked((bool) old('earns_points', $item->earns_points ?? false))
                            >

                            Mendapatkan poin
                        </label>
                    </div>
                </div>

                <div class="field full">
                    <label for="description">Keterangan</label>

                    <textarea
                        id="description"
                        name="description"
                        maxlength="2000"
                        placeholder="Keterangan tambahan item..."
                    >{{ old('description', $item->description) }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('master-barang.index') }}" class="back-btn">
                        Kembali
                    </a>

                    <button type="submit" class="save-btn">
                        {{ $editing ? 'Simpan Perubahan' : 'Simpan Barang' }}
                    </button>
                </div>

            </div>
        </form>
    </div>

@endsection
