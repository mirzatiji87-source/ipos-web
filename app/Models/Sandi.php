<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sandi extends Model
{
    protected $table = 'sandis';

    protected $fillable = [
        'angka',
        'huruf',
    ];

    protected function casts(): array
    {
        return [
            'angka' => 'integer',
        ];
    }
}
