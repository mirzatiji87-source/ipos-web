<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EMoney extends Model
{
    use SoftDeletes;

    protected $table = 'e_money';

    protected $fillable = [
        'code',
        'description',
    ];
}
