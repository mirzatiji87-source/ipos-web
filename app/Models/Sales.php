<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sales extends Model
{
    use SoftDeletes;

    protected $table = 'sales';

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
        'contact',
        'email',
        'bank_account_number',
        'bank_account_owner',
        'bank_name',
        'description',
    ];
}
