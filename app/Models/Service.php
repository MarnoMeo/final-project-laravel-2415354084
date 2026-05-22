<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    // Menentukan kolom mana saja yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = ["name", "price", "description", "status"];

    // Menghadirkan casting tipe data agar otomatis dikonversi oleh Laravel
    protected function casts(): array
    {
        return [
            "status" => "boolean",
            "price" => "integer",
        ];
    }

    /**
     * Relasi Database: Satu Service dapat digunakan di banyak Subscription
     * @return HasMany
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}