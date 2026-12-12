<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'item_id',
        'department_warehouse_id',
        'transaction_number',
        'office',
        'transaction_date',
        'transaction_type',
        'description',
        'quantity_in',
        'quantity_out',
        'party_name',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'quantity_in' => 'decimal:3',
            'quantity_out' => 'decimal:3',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function departmentWarehouse(): BelongsTo
    {
        return $this->belongsTo(
            DepartmentWarehouse::class,
            'department_warehouse_id'
        );
    }
}
