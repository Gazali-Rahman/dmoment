<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingPromo extends Model
{
    protected $fillable = [
        'booking_id',
        'promo_id',
        'discount_applied',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }
}
