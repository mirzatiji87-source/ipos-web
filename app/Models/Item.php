<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

        // Relasi master data.
        'category_id',
        'unit_id',

        // Kolom lama dipertahankan sementara.
        'category',
        'base_unit',

        'brand',
        'currency',
        'rack',
        'warehouse',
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

    public function categoryMaster(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function unitMaster(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
    public function prices(): HasMany
    {
        return $this->hasMany(ItemPrice::class);
    }
}
