<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_name',
        'event_date',
        'total_price',
        'dp_option_id',
        'status',
        'location_address',
        'location_maps_link',
        'gdrive_folder_id',
        'gdrive_selected_folder_id',
        'selection_status',
        'selected_file_ids',
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_price' => 'decimal:2',
        'selected_file_ids' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dpOption(): BelongsTo
    {
        return $this->belongsTo(DpOption::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'booking_packages')
                    ->withPivot('price')
                    ->withTimestamps();
    }

    public function addOns(): BelongsToMany
    {
        return $this->belongsToMany(AddOn::class, 'booking_addons', 'booking_id', 'addon_id')
                    ->withPivot('qty', 'subtotal')
                    ->withTimestamps();
    }

    public function bookingPromos(): HasMany
    {
        return $this->hasMany(BookingPromo::class);
    }

    public function bookingHandlers(): HasMany
    {
        return $this->hasMany(BookingHandler::class);
    }
}
