<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Identitas Pelanggan
            $table->string('code', 50)->unique();
            $table->string('name', 150)->index();

            // Alamat
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable()->index();
            $table->string('province', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('postal_code', 20)->nullable();

            // Kontak
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('contact', 100)->nullable();

            // Informasi tambahan
            $table->string('npwp', 40)->nullable();
            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
