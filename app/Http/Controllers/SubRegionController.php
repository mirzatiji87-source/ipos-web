<?php

namespace App\Http\Controllers;

use App\Models\SubRegion;

class SubRegionController extends SimpleMasterController
{
    protected function modelClass(): string
    {
        return SubRegion::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Sub Wilayah',
            'name_label' => 'Sub Wilayah',
            'description' => 'Pengelolaan data sub wilayah pelanggan.',
            'route' => 'sub-regions',
            'module' => 'master-sub-region',
            'table' => 'sub_regions',
        ];
    }
}
