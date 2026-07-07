<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DpOption extends Model
{
    use HasFactory;

    protected $fillable = ['label', 'percentage', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'percentage' => 'decimal:2',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
