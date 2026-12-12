<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointSetting extends Model
{
    protected $fillable = [
        'mode',
        'invoice_amount_per_point',
        'collection_start_date',
        'collection_end_date',
        'general_customer_code',
        'non_member_can_earn_points',
        'redemption_start_date',
        'redemption_end_date',
        'reward_receipt_message',
        'point_nominal_value',
        'point_validity_days',
        'discount_receipt_message',
    ];

    protected function casts(): array
    {
        return [
            'invoice_amount_per_point' => 'decimal:2',
            'point_nominal_value' => 'decimal:2',
            'point_validity_days' => 'integer',
            'non_member_can_earn_points' => 'boolean',
            'collection_start_date' => 'date',
            'collection_end_date' => 'date',
            'redemption_start_date' => 'date',
            'redemption_end_date' => 'date',
        ];
    }
}
