<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->foreignId('department_warehouse_id')
                ->nullable()
                ->constrained('department_warehouses')
                ->restrictOnDelete();

            $table->string('transaction_number', 50)->nullable();
            $table->string('office', 100)->nullable();

            $table->date('transaction_date');
            $table->string('transaction_type', 30);

            $table->text('description')->nullable();

            $table->decimal('quantity_in', 15, 3)->default(0);
            $table->decimal('quantity_out', 15, 3)->default(0);

            $table->string('party_name', 150)->nullable();

            $table->timestamps();

            $table->index([
                'item_id',
                'department_warehouse_id',
                'transaction_date',
            ], 'stock_movements_item_warehouse_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
