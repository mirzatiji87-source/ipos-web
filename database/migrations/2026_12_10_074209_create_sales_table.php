<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->string('code', 30)->unique();
            $table->char('currency', 3)->default('IDR');
            $table->string('name', 150);

            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('postal_code', 20)->nullable();

            $table->string('phone', 30)->nullable();
            $table->string('fax', 30)->nullable();
            $table->string('contact', 100)->nullable();
            $table->string('email', 150)->nullable();

            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_account_owner', 150)->nullable();
            $table->string('bank_name', 100)->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
