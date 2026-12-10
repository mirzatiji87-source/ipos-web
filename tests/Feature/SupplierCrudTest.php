<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdministrator(): User
    {
        return User::factory()->create([
            'name' => 'Administrator Test',
            'username' => 'ADMIN_SUPPLIER_TEST',
            'email' => 'admin-supplier@example.test',
            'role' => 'ADMINISTRATOR',
        ]);
    }

    private function validSupplierData(array $overrides = []): array
    {
        return array_merge([
            'code' => 'SP0001',
            'currency' => 'IDR',
            'name' => 'PT Supplier Demo',
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Semarang',
            'province' => 'Jawa Tengah',
            'country' => 'Indonesia',
            'postal_code' => '50123',
            'phone' => '08123456789',
            'fax' => '024123456',
            'email' => 'supplier@example.test',
            'contact' => 'Budi',
            'bank_account_number' => '0012345678',
            'bank_account_owner' => 'PT Supplier Demo',
            'bank_name' => 'Bank Demo',
            'npwp' => '123456789012345',
            'description' => 'Supplier untuk pengujian.',
            'due_days' => 0,
        ], $overrides);
    }

    public function test_administrator_can_access_supplier_list(): void
    {
        $admin = $this->createAdministrator();

        $this->actingAs($admin)
            ->get(route('suppliers.index'))
            ->assertOk();
    }

    public function test_create_form_displays_generated_code_and_readonly_currency(): void
    {
        $admin = $this->createAdministrator();

        $this->actingAs($admin)
            ->get(route('suppliers.create'))
            ->assertOk()
            ->assertSee('value="SP0001"', false)
            ->assertSee('value="IDR"', false)
            ->assertSee('readonly', false);
    }

    public function test_administrator_can_create_supplier_with_automatic_code_and_idr(): void
    {
        $admin = $this->createAdministrator();

        $response = $this->actingAs($admin)
            ->post(
                route('suppliers.store'),
                $this->validSupplierData([
                    'code' => '',
                    'currency' => 'USD',
                ])
            );

        $response->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('suppliers', [
            'code' => 'SP0001',
            'name' => 'PT Supplier Demo',
            'currency' => 'IDR',
            'due_days' => 0,
        ]);
    }

    public function test_administrator_can_update_supplier(): void
    {
        $admin = $this->createAdministrator();

        $supplier = Supplier::create(
            $this->validSupplierData()
        );

        $response = $this->actingAs($admin)
            ->put(
                route('suppliers.update', $supplier),
                $this->validSupplierData([
                    'name' => 'PT Supplier Updated',
                    'currency' => 'USD',
                ])
            );

        $response->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'code' => 'SP0001',
            'name' => 'PT Supplier Updated',
            'currency' => 'IDR',
        ]);
    }

    public function test_administrator_can_soft_delete_supplier(): void
    {
        $admin = $this->createAdministrator();

        $supplier = Supplier::create(
            $this->validSupplierData()
        );

        $response = $this->actingAs($admin)
            ->delete(route('suppliers.destroy', $supplier));

        $response->assertRedirect(route('suppliers.index'));

        $this->assertSoftDeleted('suppliers', [
            'id' => $supplier->id,
        ]);
    }

    public function test_supplier_search_matches_code_name_address_and_city(): void
    {
        $admin = $this->createAdministrator();

        Supplier::create(
            $this->validSupplierData([
                'code' => 'SP-SEARCH',
                'name' => 'PT Supplier Search',
                'address' => 'Jl. Search No. 1',
                'city' => 'Yogyakarta',
            ])
        );

        $keywords = [
            'SP-SEARCH',
            'PT Supplier Search',
            'Jl. Search No. 1',
            'Yogyakarta',
        ];

        foreach ($keywords as $keyword) {
            $this->actingAs($admin)
                ->get(route('suppliers.index', [
                    'search' => $keyword,
                ]))
                ->assertOk()
                ->assertSee('PT Supplier Search');
        }
    }

    public function test_supplier_list_can_be_sorted_by_currency(): void
    {
        $admin = $this->createAdministrator();

        $this->actingAs($admin)
            ->get(route('suppliers.index', [
                'sort' => 'currency',
                'direction' => 'asc',
            ]))
            ->assertOk();
    }

    public function test_duplicate_supplier_code_is_rejected(): void
    {
        $admin = $this->createAdministrator();

        Supplier::create(
            $this->validSupplierData()
        );

        $response = $this->actingAs($admin)
            ->post(
                route('suppliers.store'),
                $this->validSupplierData([
                    'name' => 'Supplier Duplikat',
                ])
            );

        $response->assertSessionHasErrors(['code']);
    }

    public function test_invalid_email_and_negative_due_days_are_rejected(): void
    {
        $admin = $this->createAdministrator();

        $response = $this->actingAs($admin)
            ->post(
                route('suppliers.store'),
                $this->validSupplierData([
                    'code' => 'SP-INVALID',
                    'email' => 'bukan-email',
                    'due_days' => -1,
                ])
            );

        $response->assertSessionHasErrors([
            'email',
            'due_days',
        ]);
    }

    public function test_kasir_without_supplier_permission_gets_forbidden(): void
    {
        /** @var User $kasir */
        $kasir = User::factory()->create([
            'name' => 'Kasir Test',
            'username' => 'KASIR_SUPPLIER_TEST',
            'email' => 'kasir-supplier@example.test',
            'role' => 'KASIR',
        ]);

        $this->actingAs($kasir)
            ->get(route('suppliers.index'))
            ->assertForbidden();

        $this->actingAs($kasir)
            ->get(route('suppliers.index'))
            ->assertForbidden();
    }
}
