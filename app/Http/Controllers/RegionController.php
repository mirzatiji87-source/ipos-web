<?php

namespace App\Http\Controllers;

use App\Models\Region;

class RegionController extends SimpleMasterController
{
    protected function modelClass(): string
    {
        return Region::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Wilayah',
            'name_label' => 'Wilayah',
            'description' => 'Pengelolaan data wilayah pelanggan.',
            'route' => 'regions',
            'module' => 'master-region',
            'table' => 'regions',
        ];
    }
}
