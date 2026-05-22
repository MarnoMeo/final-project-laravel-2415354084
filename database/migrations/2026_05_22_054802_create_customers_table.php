<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique(); // Email unik, tidak boleh ada yang kembar
            $table->string('phone_number')->nullable(); // Nomor telepon (opsional, boleh kosong)
            $table->string('company_name')->nullable(); // Nama perusahaan (opsional, boleh kosong)
            $table->boolean('status')->default(true); // Status pelanggan aktif/nonaktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};