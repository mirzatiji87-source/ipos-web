<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->restrictOnDelete();
        });

        // Hubungkan kategori lama berdasarkan kode master aktif.
        $categories = DB::table('categories')
            ->whereNull('deleted_at')
            ->get(['id', 'code']);

        foreach ($categories as $category) {
            DB::table('items')
                ->whereNotNull('category')
                ->whereRaw(
                    'LOWER(TRIM(category)) = ?',
                    [mb_strtolower(trim($category->code))]
                )
                ->update([
                    'category_id' => $category->id,
                ]);
        }

        // Hubungkan satuan lama berdasarkan kode master aktif.
        $units = DB::table('units')
            ->whereNull('deleted_at')
            ->get(['id', 'code']);

        foreach ($units as $unit) {
            DB::table('items')
                ->whereNotNull('base_unit')
                ->whereRaw(
                    'LOWER(TRIM(base_unit)) = ?',
                    [mb_strtolower(trim($unit->code))]
                )
                ->update([
                    'unit_id' => $unit->id,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('unit_id');
        });
    }
};
