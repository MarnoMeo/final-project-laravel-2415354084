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
        Schema::create('services', function (Blueprint $table) {
            $table->id(); // [cite: 185]
            $table->string("name"); // Nama layanan digital [cite: 186]
            $table->unsignedInteger("price"); // Harga disimpan sebagai Rupiah tanpa desimal [cite: 63, 187]
            $table->text("description")->nullable(); // Deskripsi layanan (boleh kosong) [cite: 188]
            $table->boolean("status")->default(true); // Status aktif (true) atau nonaktif (false) [cite: 65, 189]
            $table->timestamps(); // Kolom created_at dan updated_at [cite: 190]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};