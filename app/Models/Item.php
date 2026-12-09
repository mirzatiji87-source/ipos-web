<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'INV' => 'Barang',
        'ASM' => 'Rakitan',
        'NON-INV' => 'Non Inventory',
        'SRV' => 'Jasa',
    ];

    protected $fillable = [
        'item_type',
        'code',
        'name',
        'category',
        'brand',
        'currency',
        'rack',
        'warehouse',
        'base_unit',
        'barcode',
        'cost_price',
        'selling_price',
        'min_stock',
        'is_for_sale',
        'has_serial',
        'earns_points',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'min_stock' => 'decimal:3',
            'is_for_sale' => 'boolean',
            'has_serial' => 'boolean',
            'earns_points' => 'boolean',
        ];
    }
}
