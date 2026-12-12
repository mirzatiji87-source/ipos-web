<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_prices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            // unit, quantity, atau level
            $table->string('price_type', 20);

            // Khusus harga berdasarkan satuan
            $table->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->restrictOnDelete();

            // Khusus harga berdasarkan jumlah pembelian
            $table->decimal('min_quantity', 15, 3)->nullable();
            $table->decimal('max_quantity', 15, 3)->nullable();

            // Khusus harga berdasarkan level
            $table->unsignedSmallInteger('price_level')->nullable();

            $table->decimal('price', 15, 2);

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['item_id', 'price_type'],
                'item_prices_item_type_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_prices');
    }
};
