<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepartmentWarehouse extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'function',
        'description',
        'address',
        'phone',
        'fax',
    ];
}