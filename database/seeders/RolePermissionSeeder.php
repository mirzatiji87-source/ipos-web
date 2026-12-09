<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'kasir' => [
                'can_view' => true,
                'can_create' => true,
                'can_update' => false,
                'can_delete' => false,
                'can_lock_number_date' => true,
            ],

            'bayar-piutang' => [
                'can_view' => true,
                'can_create' => true,
                'can_update' => false,
                'can_delete' => false,
                'can_lock_number_date' => true,
            ],
        ];

        foreach ($permissions as $module => $permission) {
            RolePermission::updateOrCreate(
                [
                    'role' => 'KASIR',
                    'module' => $module,
                ],
                $permission
            );
        }
    }
}
