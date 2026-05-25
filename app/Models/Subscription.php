<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'service_id', 'start_date', 'end_date', 'status'];

    // Relasi ke Model Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi ke Model Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}