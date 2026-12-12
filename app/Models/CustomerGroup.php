<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'group_name',
        'discount',
        'price_level',
    ];

    protected function casts(): array
    {
        return [
            'discount' => 'decimal:2',
            'price_level' => 'integer',
        ];
    }
}
