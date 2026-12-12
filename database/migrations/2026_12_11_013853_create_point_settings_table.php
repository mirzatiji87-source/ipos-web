<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_settings', function (Blueprint $table) {
            $table->id();

            // Mode penggunaan poin
            $table->string('mode', 20)->default('disabled');

            // Pengumpulan poin
            $table->decimal('invoice_amount_per_point', 15, 2)
                ->default(10000.00);

            $table->date('collection_start_date')->nullable();
            $table->date('collection_end_date')->nullable();

            // Pelanggan umum / non-member
            $table->string('general_customer_code', 30)->default('UMUM');
            $table->boolean('non_member_can_earn_points')->default(false);

            // Penukaran poin hadiah
            $table->date('redemption_start_date')->nullable();
            $table->date('redemption_end_date')->nullable();

            $table->text('reward_receipt_message')->nullable();

            // Poin menjadi potongan
            $table->decimal('point_nominal_value', 15, 2)
                ->default(100.00);

            $table->unsignedSmallInteger('point_validity_days')
                ->default(15);

            $table->text('discount_receipt_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_settings');
    }
};
