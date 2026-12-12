<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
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

    private function createCategory(
        string $code = 'MKN',
        string $name = 'Makanan'
    ): Category {
        return Category::firstOrCreate(
            ['code' => $code],
            ['name' => $name]
        );
    }

    private function createUnit(
        string $code = 'PCS',
        string $name = 'pieces'
    ): Unit {
        return Unit::firstOrCreate(
            ['code' => $code],
            ['name' => $name]
        );
    }

    private function validItemData(array $overrides = []): array
    {
        $category = $this->createCategory();
        $unit = $this->createUnit();

        return array_merge([
            'item_type' => 'INV',
            'code' => 'ITEM-001',
            'name' => 'Kopi Demo 200gr',

            // Relasi master baru.
            'category_id' => $category->id,
            'unit_id' => $unit->id,

            // Kolom lama dipertahankan selama masa transisi.
            'category' => $category->code,
            'base_unit' => $unit->code,

            'brand' => 'Demo Brand',
            'currency' => 'IDR',
            'rack' => 'R-01',
            'warehouse' => 'UTM',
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

        $category = $this->createCategory();
        $unit = $this->createUnit();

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
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'category' => 'MKN',
            'base_unit' => 'PCS',
        ]);

        $item = Item::where('code', 'ITEM-001')->firstOrFail();

        $this->assertSame('0.250', $item->min_stock);

        $this->assertSame($category->id, $item->categoryMaster->id);
        $this->assertSame($unit->id, $item->unitMaster->id);

        $this->get(route('master-barang.index'))
            ->assertOk()
            ->assertSee('IDR')
            ->assertSee('0,25')
            ->assertSee('MKN - Makanan')
            ->assertSee('PCS');
    }

    public function test_create_form_displays_idr_and_master_dropdowns(): void
    {
        $admin = $this->createAdministrator();

        $this->createCategory();
        $this->createUnit();

        $response = $this->actingAs($admin)
            ->get(route('master-barang.create'));

        $response->assertOk();

        $response->assertSee('value="IDR"', false);
        $response->assertSee('readonly', false);

        $response->assertSee('name="category_id"', false);
        $response->assertSee('name="unit_id"', false);

        $response->assertSee('MKN - Makanan');
        $response->assertSee('PCS - pieces');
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
            'category_id' => $item->category_id,
            'unit_id' => $item->unit_id,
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

        $makanan = $this->createCategory('MKN', 'Makanan');
        $minuman = $this->createCategory('MNM', 'Minuman');

        Item::create($this->validItemData([
            'code' => 'ITEM-MKN',
            'name' => 'Kopi Makanan',
            'category_id' => $makanan->id,
            'category' => 'MKN',
        ]));

        Item::create($this->validItemData([
            'code' => 'ITEM-MIN',
            'name' => 'Teh Minuman',
            'category_id' => $minuman->id,
            'category' => 'MNM',
            'barcode' => 'BARCODE-MIN',
        ]));

        $response = $this->actingAs($admin)
            ->get(route('master-barang.index', [
                'category_id' => $makanan->id,
            ]));

        $response->assertOk();
        $response->assertSee('Kopi Makanan');
        $response->assertDontSee('Teh Minuman');
    }

    public function test_invalid_or_deleted_unit_is_rejected(): void
    {
        $admin = $this->createAdministrator();

        $deletedUnit = Unit::create([
            'code' => 'BOX',
            'name' => 'Box',
        ]);

        $deletedUnit->delete();

        $response = $this->actingAs($admin)
            ->post(
                route('master-barang.store'),
                $this->validItemData([
                    'unit_id' => $deletedUnit->id,
                ])
            );

        $response->assertSessionHasErrors('unit_id');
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
