<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    // Kolom yang aman diisi secara massal
    protected $fillable = [
        'customer_id',
        'service_id',
        'start_date',
        'end_date',
        'total_price',
        'status',
    ];

    /**
     * Relasi Balikan ke Customer (Many-to-One)
     * Data langganan ini dimiliki oleh seorang pelanggan
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relasi Balikan ke Service (Many-to-One)
     * Data langganan ini merujuk ke layanan digital tertentu
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}