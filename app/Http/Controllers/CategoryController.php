<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends SimpleMasterController
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Jenis',
            'route' => 'categories',
            'module' => 'master-category',
            'table' => 'categories',
            'item_foreign_key' => 'category_id',
            'description' => 'Jenis dipakai untuk mengelompokkan barang, misalnya Makanan, Minuman, atau ATK.',
            'code_hint' => 'Contoh: MKN',
        ];
    }
}
