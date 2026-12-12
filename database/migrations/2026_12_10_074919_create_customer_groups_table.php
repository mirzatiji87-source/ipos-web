<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_groups', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('group_name', 100);
            $table->decimal('discount', 8, 2)->default(0);
            $table->unsignedTinyInteger('price_level')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        $now = now();

        DB::table('customer_groups')->insert([
            [
                'code' => 'BRONZE',
                'group_name' => 'Bronze',
                'discount' => 6.00,
                'price_level' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'GOLD',
                'group_name' => 'Gold',
                'discount' => 10.00,
                'price_level' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'SILVER',
                'group_name' => 'Silver',
                'discount' => 8.00,
                'price_level' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'GENERAL',
                'group_name' => 'General',
                'discount' => 0.00,
                'price_level' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_groups');
    }
};
