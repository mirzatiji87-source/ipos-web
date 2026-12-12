<?php

namespace App\Http\Controllers;

use App\Models\PointSetting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PointSettingController extends Controller
{
    private function getSetting(): PointSetting
    {
        $setting = PointSetting::find(1);

        if (!$setting) {
            $setting = new PointSetting([
                'mode' => 'disabled',
                'invoice_amount_per_point' => 10000,
                'general_customer_code' => 'UMUM',
                'non_member_can_earn_points' => false,
                'point_nominal_value' => 100,
                'point_validity_days' => 15,
                'reward_receipt_message' =>
                'Point Transaksi : [PNT], Periode penukaran Point dari [TTD] s/d [TTS]. Kumpulkan sebanyak banyaknya dapatkan hadiahnya.',
                'discount_receipt_message' =>
                'Nilai Point Nominal [PNT], Tukarkan sebagai Voucher belanja, sampai tanggal [TBP]',
            ]);

            $setting->id = 1;
            $setting->save();
        }

        return $setting;
    }

    public function index(): View
    {
        return view('point-settings.index', [
            'setting' => $this->getSetting(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'non_member_can_earn_points' =>
            $request->boolean('non_member_can_earn_points'),
        ]);

        $data = $request->validate([
            'mode' => [
                'required',
                'in:disabled,reward,discount',
            ],

            'invoice_amount_per_point' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999999.99',
            ],

            'collection_start_date' => [
                'nullable',
                'required_with:collection_end_date',
                'date',
            ],

            'collection_end_date' => [
                'nullable',
                'required_with:collection_start_date',
                'date',
                'after_or_equal:collection_start_date',
            ],

            'general_customer_code' => [
                'required',
                'string',
                'max:30',
            ],

            'non_member_can_earn_points' => [
                'required',
                'boolean',
            ],

            'redemption_start_date' => [
                'nullable',
                'required_with:redemption_end_date',
                'date',
            ],

            'redemption_end_date' => [
                'nullable',
                'required_with:redemption_start_date',
                'date',
                'after_or_equal:redemption_start_date',
            ],

            'reward_receipt_message' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'point_nominal_value' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999999.99',
            ],

            'point_validity_days' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'discount_receipt_message' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $setting = $this->getSetting();

        $setting->update($data);

        return redirect()
            ->route('point-settings.index')
            ->with('success', 'Pengaturan Point Pelanggan berhasil disimpan.');
    }
}
