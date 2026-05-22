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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel customers (Jika customer dihapus, data langganannya ikut terhapus)
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            
            // Menghubungkan ke tabel services (Restrict: Service tidak boleh dihapus jika masih ada yang langganan)
            $table->foreignId('service_id')->constrained()->onDelete('restrict');
            
            $table->date('start_date'); // Tanggal mulai berlangganan
            $table->date('end_date');   // Tanggal berakhirnya langganan
            $table->unsignedInteger('total_price'); // Total biaya langganan (Rupiah)
            $table->string('status')->default('active'); // Status: active, expired, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};