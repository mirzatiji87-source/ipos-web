<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdministrator(): User
    {
        return User::factory()->create([
            'name' => 'Administrator Test',
            'username' => 'ADMIN_TEST',
            'email' => 'admin-item-test@example.test',
            'role' => 'ADMINISTRATOR',
        ]);
    }

    private function validItemData(array $overrides = []): array
    {
        return array_merge([
            'item_type' => 'INV',
            'code' => 'ITEM-001',
            'name' => 'Kopi Demo 200gr',
            'category' => 'MKN',
            'brand' => 'Demo Brand',
            'currency' => 'IDR',
            'rack' => 'R-01',
            'warehouse' => 'UTM',
            'base_unit' => 'PCS',
            'barcode' => 'DEMO123456',
            'cost_price' => '18000',
            'selling_price' => '24000',
            'min_stock' => '5',
            'is_for_sale' => '1',
            'has_serial' => '0',
            'earns_points' => '0',
            'description' => 'Item untuk pengujian.',
        ], $overrides);
    }

    public function test_administrator_can_create_item_with_idr_and_decimal_stock(): void
    {
        $admin = $this->createAdministrator();

        $response = $this->actingAs($admin)
            ->post(
                route('master-barang.store'),
                $this->validItemData([
                    'currency' => 'USD',
                    'min_stock' => '0.250',
                ])
            );

        $response->assertRedirect(route('master-barang.index'));

        $this->assertDatabaseHas('items', [
            'code' => 'ITEM-001',
            'name' => 'Kopi Demo 200gr',
            'currency' => 'IDR',
        ]);

        $item = Item::where('code', 'ITEM-001')->firstOrFail();

        $this->assertSame('0.250', $item->min_stock);

        $this->get(route('master-barang.index'))
            ->assertOk()
            ->assertSee('IDR')
            ->assertSee('0,25');
    }

    public function test_create_form_displays_idr_as_readonly(): void
    {
        $admin = $this->createAdministrator();

        $response = $this->actingAs($admin)
            ->get(route('master-barang.create'));

        $response->assertOk();
        $response->assertSee('value="IDR"', false);
        $response->assertSee('readonly', false);
    }

    public function test_administrator_can_update_item(): void
    {
        $admin = $this->createAdministrator();

        $item = Item::create($this->validItemData());

        $response = $this->actingAs($admin)
            ->put(
                route('master-barang.update', $item),
                $this->validItemData([
                    'name' => 'Kopi Demo Updated',
                    'currency' => 'USD',
                    'min_stock' => '10',
                ])
            );

        $response->assertRedirect(route('master-barang.index'));

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'name' => 'Kopi Demo Updated',
            'currency' => 'IDR',
            'min_stock' => '10',
        ]);
    }

    public function test_administrator_can_soft_delete_item(): void
    {
        $admin = $this->createAdministrator();

        $item = Item::create($this->validItemData());

        $response = $this->actingAs($admin)
            ->delete(route('master-barang.destroy', $item));

        $response->assertRedirect(route('master-barang.index'));

        $this->assertSoftDeleted('items', [
            'id' => $item->id,
        ]);
    }

    public function test_search_can_find_item_by_code_name_and_barcode(): void
    {
        $admin = $this->createAdministrator();

        Item::create($this->validItemData([
            'code' => 'ITEM-SEARCH',
            'name' => 'Kopi Arabika Search',
            'barcode' => 'BARCODE-SEARCH',
        ]));

        $keywords = [
            'ITEM-SEARCH',
            'Kopi Arabika Search',
            'BARCODE-SEARCH',
        ];

        foreach ($keywords as $keyword) {
            $this->actingAs($admin)
                ->get(route('master-barang.index', [
                    'search' => $keyword,
                ]))
                ->assertOk()
                ->assertSee('Kopi Arabika Search');
        }
    }

    public function test_category_filter_only_displays_matching_items(): void
    {
        $admin = $this->createAdministrator();

        Item::create($this->validItemData([
            'code' => 'ITEM-MKN',
            'name' => 'Kopi Makanan',
            'category' => 'MKN',
        ]));

        Item::create($this->validItemData([
            'code' => 'ITEM-MIN',
            'name' => 'Teh Minuman',
            'category' => 'MIN',
            'barcode' => 'BARCODE-MIN',
        ]));

        $response = $this->actingAs($admin)
            ->get(route('master-barang.index', [
                'category' => 'MKN',
            ]));

        $response->assertOk();
        $response->assertSee('Kopi Makanan');
        $response->assertDontSee('Teh Minuman');
    }

    public function test_duplicate_code_and_barcode_are_rejected(): void
    {
        $admin = $this->createAdministrator();

        Item::create($this->validItemData());

        $response = $this->actingAs($admin)
            ->post(
                route('master-barang.store'),
                $this->validItemData([
                    'name' => 'Barang Duplikat',
                ])
            );

        $response->assertSessionHasErrors([
            'code',
            'barcode',
        ]);
    }
}
