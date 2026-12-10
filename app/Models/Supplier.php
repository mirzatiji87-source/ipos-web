<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'currency',
        'name',
        'address',
        'city',
        'province',
        'country',
        'postal_code',
        'phone',
        'fax',
        'email',
        'contact',
        'bank_account_number',
        'bank_account_owner',
        'bank_name',
        'npwp',
        'description',
        'due_days',
    ];

    protected function casts(): array
    {
        return [
            'due_days' => 'integer',
        ];
    }
}
