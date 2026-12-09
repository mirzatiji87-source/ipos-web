<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->string('item_type', 12)->default('INV');
            $table->string('code', 50)->unique();
            $table->string('name', 150);

            $table->string('category', 100)->nullable()->index();
            $table->string('brand', 100)->nullable()->index();

            $table->char('currency', 3)->default('IDR');
            $table->string('rack', 60)->nullable();
            $table->string('warehouse', 60)->nullable();

            $table->string('base_unit', 30);
            $table->string('barcode', 100)->nullable()->unique();

            $table->decimal('cost_price', 15, 2)->default(0);
            $table->decimal('selling_price', 15, 2)->default(0);
            $table->decimal('min_stock', 15, 3)->default(0);

            $table->boolean('is_for_sale')->default(true);
            $table->boolean('has_serial')->default(false);
            $table->boolean('earns_points')->default(false);

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
