<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_master_barang(): void
    {
        $response = $this->get('/master-barang');

        $response->assertRedirect('/login');
    }

    public function test_administrator_can_access_master_barang(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'username' => 'ADMIN',
            'email' => 'admin-test@example.test',
            'role' => 'ADMINISTRATOR',
        ]);

        $response = $this->actingAs($admin)
            ->get('/master-barang');

        $response->assertOk();
    }

    public function test_kasir_without_master_item_permission_gets_forbidden(): void
    {
        /** @var User $kasir */
        $kasir = User::factory()->create([
            'name' => 'Kasir Testing',
            'username' => 'KASIR_TEST',
            'email' => 'kasir-test@example.test',
            'role' => 'KASIR',
        ]);

        $response = $this->actingAs($kasir)
            ->get('/master-barang');

        $response->assertForbidden();
    }


    public function test_guest_cannot_access_module_overview(): void
    {
        $this->get('/modul/master-data')
            ->assertRedirect('/login');
    }

    public function test_administrator_can_access_module_overview(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create([
            'username' => 'ADMIN_MODULE_TEST',
            'role' => 'ADMINISTRATOR',
        ]);

        $this->actingAs($admin)
            ->get('/modul/master-data')
            ->assertOk();
    }

    public function test_kasir_cannot_access_module_without_group_permission(): void
    {
        /** @var User $kasir */
        $kasir = User::factory()->create([
            'username' => 'KASIR_MODULE_TEST',
            'role' => 'KASIR',
        ]);

        $this->actingAs($kasir)
            ->get('/modul/master-data')
            ->assertForbidden();
    }


}
