<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdministrator(): User
    {
        return User::factory()->create([
            'name' => 'Administrator Test',
            'username' => 'ADMIN_CUSTOMER_TEST',
            'email' => 'admin-customer@example.test',
            'role' => 'ADMINISTRATOR',
        ]);
    }

    private function validCustomerData(array $overrides = []): array
    {
        return array_merge([
            'code' => 'PL0001',
            'name' => 'Pelanggan Demo',
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Magelang',
            'province' => 'Jawa Tengah',
            'country' => 'Indonesia',
            'postal_code' => '56111',
            'phone' => '08123456789',
            'email' => 'pelanggan@example.test',
            'contact' => 'Budi',
            'npwp' => '123456789012345',
            'description' => 'Pelanggan untuk pengujian.',
        ], $overrides);
    }

    public function test_administrator_can_access_customer_list(): void
    {
        $this->actingAs($this->createAdministrator())
            ->get(route('customers.index'))
            ->assertOk();
    }

    public function test_create_form_displays_generated_code(): void
    {
        $this->actingAs($this->createAdministrator())
            ->get(route('customers.create'))
            ->assertOk()
            ->assertSee('value="PL0001"', false);
    }

    public function test_administrator_can_create_customer_with_automatic_code(): void
    {
        $response = $this->actingAs($this->createAdministrator())
            ->post(
                route('customers.store'),
                $this->validCustomerData(['code' => ''])
            );

        $response->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'code' => 'PL0001',
            'name' => 'Pelanggan Demo',
        ]);
    }

    public function test_next_code_continues_after_soft_deleted_customer(): void
    {
        $customer = Customer::create($this->validCustomerData());
        $customer->delete();

        $this->actingAs($this->createAdministrator())
            ->get(route('customers.create'))
            ->assertOk()
            ->assertSee('value="PL0002"', false);
    }

    public function test_administrator_can_update_customer(): void
    {
        $customer = Customer::create($this->validCustomerData());

        $response = $this->actingAs($this->createAdministrator())
            ->put(
                route('customers.update', $customer->id),
                $this->validCustomerData(['name' => 'Pelanggan Updated'])
            );

        $response->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'code' => 'PL0001',
            'name' => 'Pelanggan Updated',
        ]);
    }

    public function test_administrator_can_soft_delete_customer(): void
    {
        $customer = Customer::create($this->validCustomerData());

        $response = $this->actingAs($this->createAdministrator())
            ->delete(route('customers.destroy', $customer->id));

        $response->assertRedirect(route('customers.index'));

        $this->assertSoftDeleted('customers', [
            'id' => $customer->id,
        ]);
    }

    public function test_search_only_displays_matching_customers(): void
    {
        Customer::create($this->validCustomerData([
            'code' => 'PL-ALPHA',
            'name' => 'Pelanggan Alpha',
            'city' => 'Yogyakarta',
        ]));

        Customer::create($this->validCustomerData([
            'code' => 'PL-BETA',
            'name' => 'Pelanggan Beta',
            'city' => 'Semarang',
        ]));

        $admin = $this->createAdministrator();

        foreach (['PL-ALPHA', 'Pelanggan Alpha', 'Yogyakarta'] as $keyword) {
            $this->actingAs($admin)
                ->get(route('customers.index', ['search' => $keyword]))
                ->assertOk()
                ->assertSee('Pelanggan Alpha')
                ->assertDontSee('Pelanggan Beta');
        }
    }

    public function test_customer_list_can_be_sorted_by_name(): void
    {
        $this->actingAs($this->createAdministrator())
            ->get(route('customers.index', [
                'sort' => 'name',
                'direction' => 'desc',
            ]))
            ->assertOk();
    }

    public function test_duplicate_customer_code_is_rejected(): void
    {
        Customer::create($this->validCustomerData());

        $this->actingAs($this->createAdministrator())
            ->post(
                route('customers.store'),
                $this->validCustomerData(['name' => 'Pelanggan Duplikat'])
            )
            ->assertSessionHasErrors(['code']);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->actingAs($this->createAdministrator())
            ->post(
                route('customers.store'),
                $this->validCustomerData([
                    'code' => 'PL-INVALID',
                    'email' => 'bukan-email',
                ])
            )
            ->assertSessionHasErrors(['email']);
    }

    public function test_kasir_without_customer_permission_gets_forbidden(): void
    {
        /** @var User $kasir */
        $kasir = User::factory()->create([
            'username' => 'KASIR_CUSTOMER_TEST',
            'email' => 'kasir-customer@example.test',
            'role' => 'KASIR',
        ]);

        $this->actingAs($kasir)
            ->get(route('customers.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('customers.index'))
            ->assertRedirect('/login');
    }
}
