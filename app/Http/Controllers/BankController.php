<?php

namespace App\Http\Controllers;

use App\Models\Bank;

class BankController extends SimpleMasterController
{
    protected function modelClass(): string
    {
        return Bank::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Bank',
            'route' => 'banks',
            'module' => 'master-bank',
            'table' => 'banks',
            'description' => 'Pengelolaan kode dan nama bank.',
            'code_hint' => 'Contoh: BCA',
        ];
    }
}