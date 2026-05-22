<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    // Kolom yang diizinkan untuk diisi secara massal
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'company_name',
        'status',
    ];

    // Menjamin konversi tipe data status otomatis menjadi boolean (true/false)
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Relasi ke tabel Subscription (One-to-Many)
     * Seorang pelanggan bisa memiliki banyak data langganan layanan
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}