<?php

namespace App\Http\Controllers;

use App\Models\Unit;

class UnitController extends SimpleMasterController
{
    protected function modelClass(): string
    {
        return Unit::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Satuan',
            'route' => 'units',
            'module' => 'master-unit',
            'table' => 'units',
            'item_foreign_key' => 'unit_id',
            'description' => 'Satuan menentukan ukuran atau unit barang, misalnya PCS, DUS, atau KG.',
            'code_hint' => 'Contoh: PCS',
        ];
    }
}
