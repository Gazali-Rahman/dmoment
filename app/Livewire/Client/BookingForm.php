<?php

namespace App\Livewire\Client;

use App\Models\Package;
use App\Models\AddOn;
use App\Models\DpOption;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Title;
use Illuminate\Support\Str;

#[Title('Pemesanan Paket - Dmoment')]
class BookingForm extends Component
{
    public Package $package;
    public $event_date;
    public $client_name;
    public $selected_addons = [];
    public $dp_option_id;

    public $location_address;
    public $location_maps_link;

    public $addons_list = [];
    public $dp_options_list = [];
    public $disabledDates = [];

    public $total_price = 0;
    public $dp_amount = 0;

    public function mount(Package $package)
    {
        $this->package = $package;
        $this->client_name = auth()->user()->name; // Default to user's name
        $this->addons_list = AddOn::all();
        $this->dp_options_list = DpOption::where('is_active', true)->get();
        $this->dp_option_id = $this->dp_options_list->first()->id ?? null;

        foreach($this->addons_list as $addon) {
            $this->selected_addons[$addon->id] = false;
        }

        // Calculate disabled dates
        $maxBookings = (int) (\App\Models\Setting::where('key', 'max_bookings_per_day')->value('value') ?? 2);
        $bookedDates = Booking::select('event_date')
            ->where('status', '!=', 'cancelled')
            ->groupBy('event_date')
            ->havingRaw('COUNT(*) >= ?', [$maxBookings])
            ->get();
            
        foreach ($bookedDates as $b) {
            $this->disabledDates[] = $b->event_date->format('Y-m-d');
        }
        
        $this->calculateTotal();
    }

    public function updated($property)
    {
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total_price = $this->package->base_price;
        
        foreach ($this->selected_addons as $addonId => $isSelected) {
            if ($isSelected) {
                $addon = $this->addons_list->firstWhere('id', $addonId);
                if ($addon) {
                    $this->total_price += $addon->price;
                }
            }
        }

        if ($this->dp_option_id) {
            $dpOption = $this->dp_options_list->firstWhere('id', $this->dp_option_id);
            if ($dpOption) {
                $this->dp_amount = $this->total_price * ($dpOption->percentage / 100);
            }
        } else {
            $this->dp_amount = $this->total_price;
        }
    }

    public $current_booking_id = null;

    public function submit()
    {
        $this->validate([
            'client_name' => 'required|string|max:255',
            'event_date' => 'required|date|after:today',
            'dp_option_id' => 'required|exists:dp_options,id',
            'location_address' => 'required|string|max:1000',
            'location_maps_link' => 'required|url|max:255',
        ]);

        // Validate max bookings per day
        $maxBookings = (int) (\App\Models\Setting::where('key', 'max_bookings_per_day')->value('value') ?? 2);
        
        // Exclude current booking from the count if updating
        $existingBookingsQuery = Booking::whereDate('event_date', $this->event_date)
                                   ->where('status', '!=', 'cancelled');
        if ($this->current_booking_id) {
            $existingBookingsQuery->where('id', '!=', $this->current_booking_id);
        }
        $existingBookings = $existingBookingsQuery->count();
        
        if ($existingBookings >= $maxBookings) {
            $this->addError('event_date', 'Maaf, jadwal untuk tanggal tersebut sudah penuh (Maksimal ' . $maxBookings . ' pesanan). Silakan pilih tanggal lain.');
            return;
        }

        if ($this->current_booking_id) {
            $booking = Booking::find($this->current_booking_id);
            if (!$booking || $booking->status !== 'pending') {
                $this->addError('midtrans', 'Pesanan ini sudah tidak dapat diubah.');
                return;
            }
            $booking->update([
                'client_name' => $this->client_name,
                'event_date' => $this->event_date,
                'total_price' => $this->total_price,
                'dp_option_id' => $this->dp_option_id,
                'location_address' => $this->location_address,
                'location_maps_link' => $this->location_maps_link,
            ]);
            // Detach previous packages/addons
            $booking->packages()->detach();
            $booking->addOns()->detach();
        } else {
            // Create booking
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'client_name' => $this->client_name,
                'event_date' => $this->event_date,
                'total_price' => $this->total_price,
                'dp_option_id' => $this->dp_option_id,
                'status' => 'pending',
                'location_address' => $this->location_address,
                'location_maps_link' => $this->location_maps_link,
            ]);
            $this->current_booking_id = $booking->id;
        }

        // Attach package
        $booking->packages()->attach($this->package->id, [
            'price' => $this->package->base_price
        ]);

        // Attach addons
        foreach ($this->selected_addons as $addonId => $isSelected) {
            if ($isSelected) {
                $addon = $this->addons_list->firstWhere('id', $addonId);
                if ($addon) {
                    $booking->addOns()->attach($addon->id, [
                        'qty' => 1,
                        'subtotal' => $addon->price
                    ]);
                }
            }
        }

        // Payment setup
        $paymentType = 'dp';
        $selectedDpOption = $this->dp_options_list->firstWhere('id', $this->dp_option_id);
        if ($selectedDpOption && $selectedDpOption->percentage == 100) {
            $paymentType = 'final';
        }

        // Always generate a new order_id to allow changing payment method in Midtrans Snap
        $orderId = 'TRX-' . time() . '-' . Str::random(5);
        
        $payment = Payment::updateOrCreate(
            [
                'booking_id' => $booking->id,
                'status' => 'pending' // Only update pending payments, though there should only be one
            ],
            [
                'midtrans_order_id' => $orderId,
                'amount' => $this->dp_amount,
                'type' => $paymentType,
                'status' => 'pending'
            ]
        );

        // Integrate with Midtrans
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $this->dp_amount,
            ],
            'customer_details' => [
                'first_name' => $this->client_name,
                'email' => auth()->user()->email,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Save token
            $payment->update(['snap_token' => $snapToken]);
            
            // Dispatch browser event to open Snap
            $this->dispatch('open-snap', token: $snapToken);
        } catch (\Exception $e) {
            $this->addError('midtrans', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.client.booking-form')->layout('components.layouts.app');
    }
}
