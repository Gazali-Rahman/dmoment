<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'code',
        'discount_type',
        'discount_amount',
        'valid_until',
        'is_active',
        'description',
    ];

    protected $casts = [
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function bookingPromos()
    {
        return $this->hasMany(BookingPromo::class);
    }
}
