@extends('layouts.app')

@section('title', 'Point Pelanggan | iPos Web')
@section('breadcrumb', 'Master Data / Point Pelanggan')
@section('page_heading', 'Pengaturan Point Pelanggan')

@section('content')

<style>
    .point-page {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .point-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 22px;
    }

    .point-modes {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }

    .point-mode {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 13px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .point-mode:has(input:checked) {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .point-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .point-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .point-field label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }

    .point-field input,
    .point-field textarea {
        width: 100%;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 13px;
        background: #fff;
        color: #1f2937;
    }

    .point-field textarea {
        resize: vertical;
        min-height: 105px;
    }

    .point-field input:focus,
    .point-field textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
    }

    .point-section-title {
        grid-column: 1 / -1;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        padding-bottom: 9px;
        border-bottom: 1px solid #e5e7eb;
        margin-top: 8px;
    }

    .point-date-range {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .point-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        color: #374151;
        padding: 10px 0;
    }

    .point-checkbox input {
        width: 16px;
        height: 16px;
    }

    .point-hint {
        font-size: 11px;
        line-height: 1.6;
        color: #64748b;
    }

    .point-error {
        font-size: 11px;
        color: #dc2626;
    }

    .point-legend {
        padding: 14px;
        margin-top: 20px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        font-size: 11px;
        line-height: 1.8;
        color: #475569;
    }

    .point-warning {
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.6;
        margin-top: 15px;
    }

    .point-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .point-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border: 0;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .point-save {
        color: #fff;
        background: #2563eb;
    }

    .point-close-feature {
        color: #fff;
        background: #dc2626;
    }

    .point-close {
        color: #374151;
        background: #e5e7eb;
    }

    .point-btn:hover {
        filter: brightness(.95);
    }

    @media (max-width: 768px) {
        .point-panel {
            padding: 16px;
        }

        .point-modes {
            grid-template-columns: 1fr;
        }

        .point-grid {
            grid-template-columns: 1fr;
        }

        .point-section-title {
            grid-column: 1;
        }

        .point-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .point-actions button,
        .point-actions a {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .point-date-range {
            grid-template-columns: 1fr;
        }

        .point-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="point-page">

    @if(session('success'))
    <div class="mst-alert mst-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mst-form-alert">
        <strong>Periksa kembali pengaturan berikut:</strong>

        <ul style="padding-left: 18px; margin-top: 7px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="point-panel">

        <form
            id="point-setting-form"
            method="POST"
            action="{{ route('point-settings.update') }}">
            @csrf
            @method('PUT')

            {{-- Mode Point --}}
            <div class="point-modes">

                <label class="point-mode">
                    <input
                        type="radio"
                        name="mode"
                        value="disabled"
                        @checked(old('mode', $setting->mode) === 'disabled')
                    >
                    Tidak Memakai Point
                </label>

                <label class="point-mode">
                    <input
                        type="radio"
                        name="mode"
                        value="reward"
                        @checked(old('mode', $setting->mode) === 'reward')
                    >
                    Point Tukar Hadiah
                </label>

                <label class="point-mode">
                    <input
                        type="radio"
                        name="mode"
                        value="discount"
                        @checked(old('mode', $setting->mode) === 'discount')
                    >
                    Point Menjadi Potongan
                </label>

            </div>

            <div class="point-grid">

                {{-- Pengumpulan Point --}}
                <div class="point-section-title">
                    Pengumpulan Point
                </div>

                <div class="point-field">
                    <label for="invoice_amount_per_point">
                        1 Point Setiap Kelipatan Faktur
                    </label>

                    <input
                        id="invoice_amount_per_point"
                        type="number"
                        name="invoice_amount_per_point"
                        min="0.01"
                        step="0.01"
                        value="{{ old('invoice_amount_per_point', $setting->invoice_amount_per_point) }}"
                        required>

                    @error('invoice_amount_per_point')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="point-field">
                    <label>Masa Periode Point Dari / Sampai</label>

                    <div class="point-date-range">
                        <input
                            type="date"
                            name="collection_start_date"
                            aria-label="Tanggal mulai pengumpulan point"
                            value="{{ old('collection_start_date', $setting->collection_start_date?->format('Y-m-d')) }}">

                        <input
                            type="date"
                            name="collection_end_date"
                            aria-label="Tanggal akhir pengumpulan point"
                            value="{{ old('collection_end_date', $setting->collection_end_date?->format('Y-m-d')) }}">
                    </div>

                    @error('collection_start_date')
                    <span class="point-error">{{ $message }}</span>
                    @enderror

                    @error('collection_end_date')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Pelanggan Umum --}}
                <div class="point-section-title">
                    Pelanggan Umum / Non Member
                </div>

                <div class="point-field">
                    <label for="general_customer_code">
                        Pelanggan Umum / non member
                    </label>

                    <input
                        id="general_customer_code"
                        type="text"
                        name="general_customer_code"
                        maxlength="30"
                        value="{{ old('general_customer_code', $setting->general_customer_code) }}"
                        required>

                    @error('general_customer_code')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="point-field">
                    <label>Hak Poin Non Member</label>

                    <label class="point-checkbox">
                        <input
                            type="hidden"
                            name="non_member_can_earn_points"
                            value="0">

                        <input
                            type="checkbox"
                            name="non_member_can_earn_points"
                            value="1"
                            @checked(old( 'non_member_can_earn_points' ,
                            $setting->non_member_can_earn_points
                        ))
                        >
                        Non Member dapat Point
                    </label>
                </div>

                {{-- Penukaran Point --}}
                <div class="point-section-title">
                    Penukaran Point / Hadiah
                </div>

                <div class="point-field">
                    <label>Masa Tukar Point Dari / Sampai</label>

                    <div class="point-date-range">
                        <input
                            type="date"
                            name="redemption_start_date"
                            aria-label="Tanggal mulai penukaran point"
                            value="{{ old('redemption_start_date', $setting->redemption_start_date?->format('Y-m-d')) }}">

                        <input
                            type="date"
                            name="redemption_end_date"
                            aria-label="Tanggal akhir penukaran point"
                            value="{{ old('redemption_end_date', $setting->redemption_end_date?->format('Y-m-d')) }}">
                    </div>

                    @error('redemption_start_date')
                    <span class="point-error">{{ $message }}</span>
                    @enderror

                    @error('redemption_end_date')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="point-field">
                    <label for="reward_receipt_message">
                        Keterangan Saat Cetak Penjualan
                    </label>

                    <textarea
                        id="reward_receipt_message"
                        name="reward_receipt_message"
                        maxlength="5000"
                        placeholder="Keterangan untuk penukaran hadiah...">{{ old('reward_receipt_message', $setting->reward_receipt_message) }}</textarea>

                    @error('reward_receipt_message')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Potongan --}}
                <div class="point-section-title">
                    Point Menjadi Potongan
                </div>

                <div class="point-field">
                    <label for="point_nominal_value">
                        Nilai Tukar Nominal per 1 Point
                    </label>

                    <input
                        id="point_nominal_value"
                        type="number"
                        name="point_nominal_value"
                        min="0.01"
                        step="0.01"
                        value="{{ old('point_nominal_value', $setting->point_nominal_value) }}"
                        required>

                    @error('point_nominal_value')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="point-field">
                    <label for="point_validity_days">
                        Masa Berlaku Point Setiap Transaksi (Hari)
                    </label>

                    <input
                        id="point_validity_days"
                        type="number"
                        name="point_validity_days"
                        min="1"
                        max="65535"
                        step="1"
                        value="{{ old('point_validity_days', $setting->point_validity_days) }}"
                        required>

                    @error('point_validity_days')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="point-field" style="grid-column: 1 / -1;">
                    <label for="discount_receipt_message">
                        Keterangan Saat Cetak Penjualan
                    </label>

                    <textarea
                        id="discount_receipt_message"
                        name="discount_receipt_message"
                        maxlength="5000"
                        placeholder="Keterangan untuk point menjadi potongan...">{{ old('discount_receipt_message', $setting->discount_receipt_message) }}</textarea>

                    @error('discount_receipt_message')
                    <span class="point-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="point-legend">
                <strong>Keterangan kode otomatis pada struk:</strong>

                <br>
                <strong>[PNT]</strong> : Point Faktur

                <br>
                <strong>[MPD] / [MPS]</strong> : Masa Pengumpulan Point Dari / Sampai

                <br>
                <strong>[TTD] / [TTS]</strong> : Tanggal Tukar Dari / Sampai

                <br>
                <strong>[TBP]</strong> : Tanggal Berlaku Point

                <br>
                <strong>[TOP]</strong> : Total Point sampai transaksi dibuat
            </div>

            <div class="point-warning">
                Penting: Jangan mengubah Setting Point ini apabila proses
                masa periode pengumpulan point sudah berjalan.
            </div>

            <div class="point-actions">

                <button
                    type="button"
                    id="disable-point-button"
                    class="point-btn point-close-feature">
                    Tutup Point
                </button>

                <button type="submit" class="point-btn point-save">
                    Simpan
                </button>

                <a
                    href="{{ route('module.show', 'master-data') }}"
                    class="point-btn point-close">
                    Tutup
                </a>

            </div>

        </form>

    </div>

</div>

<script>
    document.getElementById('disable-point-button')
        .addEventListener('click', function() {
            const confirmed = confirm(
                'Nonaktifkan penggunaan Point Pelanggan?'
            );

            if (!confirmed) {
                return;
            }

            document.querySelector(
                'input[name="mode"][value="disabled"]'
            ).checked = true;

            document.getElementById('point-setting-form').requestSubmit();
        });
</script>

@endsection