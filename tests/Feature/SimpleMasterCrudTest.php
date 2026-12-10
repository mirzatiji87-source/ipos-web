<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SimpleMasterCrudTest extends TestCase
{
    use RefreshDatabase;

    public static function masters(): array
    {
        return [
            'jenis' => ['categories', 'categories'],
            'satuan' => ['units', 'units'],
        ];
    }

    private function createAdministrator(): User
    {
        return User::factory()->create([
            'name' => 'Administrator Test',
            'username' => 'ADMIN_MASTER_TEST',
            'email' => 'admin-master@example.test',
            'role' => 'ADMINISTRATOR',
        ]);
    }

    private function insertRecord(
        string $table,
        string $code,
        string $name
    ): int {
        return DB::table($table)->insertGetId([
            'code' => $code,
            'name' => $name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    #[DataProvider('masters')]
    public function test_administrator_can_access_list(
        string $route,
        string $table
    ): void {
        $this->actingAs($this->createAdministrator())
            ->get(route($route . '.index'))
            ->assertOk();
    }

    #[DataProvider('masters')]
    public function test_administrator_can_create_record_with_normalized_input(
        string $route,
        string $table
    ): void {
        $response = $this->actingAs($this->createAdministrator())
            ->post(route($route . '.store'), [
                'code' => '  mkn ',
                'name' => '  Contoh Nama  ',
            ]);

        $response->assertRedirect(route($route . '.index'));

        $this->assertDatabaseHas($table, [
            'code' => 'MKN',
            'name' => 'Contoh Nama',
        ]);
    }

    #[DataProvider('masters')]
    public function test_code_and_name_are_required(
        string $route,
        string $table
    ): void {
        $this->actingAs($this->createAdministrator())
            ->post(route($route . '.store'), [
                'code' => '',
                'name' => '',
            ])
            ->assertSessionHasErrors(['code', 'name']);
    }

    #[DataProvider('masters')]
    public function test_duplicate_code_is_rejected(
        string $route,
        string $table
    ): void {
        $this->insertRecord($table, 'MKN', 'Nama Pertama');

        $this->actingAs($this->createAdministrator())
            ->post(route($route . '.store'), [
                'code' => 'mkn',
                'name' => 'Nama Kedua',
            ])
            ->assertSessionHasErrors(['code']);
    }

    #[DataProvider('masters')]
    public function test_administrator_can_update_record_and_keep_same_code(
        string $route,
        string $table
    ): void {
        $id = $this->insertRecord($table, 'MKN', 'Nama Lama');

        $response = $this->actingAs($this->createAdministrator())
            ->put(route($route . '.update', $id), [
                'code' => 'MKN',
                'name' => 'Nama Baru',
            ]);

        $response->assertRedirect(route($route . '.index'));

        $this->assertDatabaseHas($table, [
            'id' => $id,
            'code' => 'MKN',
            'name' => 'Nama Baru',
        ]);
    }

    #[DataProvider('masters')]
    public function test_administrator_can_soft_delete_record(
        string $route,
        string $table
    ): void {
        $id = $this->insertRecord($table, 'MKN', 'Nama Hapus');

        $response = $this->actingAs($this->createAdministrator())
            ->delete(route($route . '.destroy', $id));

        $response->assertRedirect(route($route . '.index'));

        $this->assertSoftDeleted($table, ['id' => $id]);
    }

    #[DataProvider('masters')]
    public function test_search_only_displays_matching_records(
        string $route,
        string $table
    ): void {
        $this->insertRecord($table, 'AAA', 'Alpha Pencarian');
        $this->insertRecord($table, 'BBB', 'Beta Pencarian');

        $admin = $this->createAdministrator();

        $this->actingAs($admin)
            ->get(route($route . '.index', ['search' => 'Alpha']))
            ->assertOk()
            ->assertSee('Alpha Pencarian')
            ->assertDontSee('Beta Pencarian');

        $this->actingAs($admin)
            ->get(route($route . '.index', ['search' => 'BBB']))
            ->assertOk()
            ->assertSee('Beta Pencarian')
            ->assertDontSee('Alpha Pencarian');
    }

    #[DataProvider('masters')]
    public function test_kasir_without_permission_gets_forbidden(
        string $route,
        string $table
    ): void {
        /** @var User $kasir */
        $kasir = User::factory()->create([
            'username' => 'KASIR_MASTER_TEST',
            'email' => 'kasir-master@example.test',
            'role' => 'KASIR',
        ]);

        $this->actingAs($kasir)
            ->get(route($route . '.index'))
            ->assertForbidden();
    }

    #[DataProvider('masters')]
    public function test_guest_is_redirected_to_login(
        string $route,
        string $table
    ): void {
        $this->get(route($route . '.index'))
            ->assertRedirect('/login');
    }
}
