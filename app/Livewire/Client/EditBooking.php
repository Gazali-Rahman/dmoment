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

#[Title('Ubah Rincian Pesanan - Dmoment')]
class EditBooking extends Component
{
    public Booking $booking;
    public $package_id;
    public $packages_list = [];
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
    public $paid_amount = 0;

    public function mount($id)
    {
        $this->booking = Booking::with(['packages', 'addOns', 'payments'])->findOrFail($id);
        
        if ($this->booking->user_id !== auth()->id() || ($this->booking->status !== 'pending' && $this->booking->status !== 'dp_paid')) {
            abort(403);
        }

        $this->packages_list = Package::where('is_active', true)->get();
        $this->package_id = $this->booking->packages->first()->id ?? $this->packages_list->first()->id;

        $this->client_name = $this->booking->client_name ?? auth()->user()->name;
        $this->event_date = $this->booking->event_date ? $this->booking->event_date->format('Y-m-d') : null;
        $this->location_address = $this->booking->location_address;
        $this->location_maps_link = $this->booking->location_maps_link;
        $this->dp_option_id = $this->booking->dp_option_id;
        
        $this->addons_list = AddOn::all();
        $this->dp_options_list = DpOption::where('is_active', true)->get();

        $bookingAddonIds = $this->booking->addOns->pluck('id')->toArray();
        foreach($this->addons_list as $addon) {
            $this->selected_addons[$addon->id] = in_array($addon->id, $bookingAddonIds);
        }

        $this->paid_amount = $this->booking->payments->where('status', 'settlement')->sum('amount');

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
        $selectedPackage = $this->packages_list->firstWhere('id', $this->package_id);
        $this->total_price = $selectedPackage ? $selectedPackage->base_price : 0;
        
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

    public function submit()
    {
        $this->validate([
            'client_name' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'dp_option_id' => 'required|exists:dp_options,id',
            'location_address' => 'required|string|max:1000',
            'location_maps_link' => 'required|url|max:255',
            'package_id' => 'required|exists:packages,id'
        ]);

        if ($this->booking->status === 'dp_paid') {
            if ($this->total_price < $this->paid_amount) {
                $this->addError('package_id', 'Total harga pesanan baru tidak boleh lebih kecil dari nominal yang sudah Anda bayarkan (Rp ' . number_format($this->paid_amount, 0, ',', '.') . ').');
                return;
            }
        }

        // Validate max bookings per day
        $maxBookings = (int) (\App\Models\Setting::where('key', 'max_bookings_per_day')->value('value') ?? 2);
        
        // Exclude current booking from the count
        $existingBookingsQuery = Booking::whereDate('event_date', $this->event_date)
                                   ->where('status', '!=', 'cancelled')
                                   ->where('id', '!=', $this->booking->id);
        
        $existingBookings = $existingBookingsQuery->count();
        
        if ($existingBookings >= $maxBookings) {
            $this->addError('event_date', 'Maaf, jadwal untuk tanggal tersebut sudah penuh (Maksimal ' . $maxBookings . ' pesanan). Silakan pilih tanggal lain.');
            return;
        }

        $this->booking->update([
            'client_name' => $this->client_name,
            'event_date' => $this->event_date,
            'total_price' => $this->total_price,
            'dp_option_id' => $this->dp_option_id,
            'location_address' => $this->location_address,
            'location_maps_link' => $this->location_maps_link,
        ]);

        // Detach previous packages/addons
        $this->booking->packages()->detach();
        $this->booking->addOns()->detach();

        // Attach package
        $selectedPackage = $this->packages_list->firstWhere('id', $this->package_id);
        $this->booking->packages()->attach($this->package_id, [
            'price' => $selectedPackage->base_price
        ]);

        // Attach addons
        foreach ($this->selected_addons as $addonId => $isSelected) {
            if ($isSelected) {
                $addon = $this->addons_list->firstWhere('id', $addonId);
                if ($addon) {
                    $this->booking->addOns()->attach($addon->id, [
                        'qty' => 1,
                        'subtotal' => $addon->price
                    ]);
                }
            }
        }

        session()->flash('message', 'Rincian pesanan berhasil diperbarui.');
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.client.edit-booking')->layout('components.layouts.app');
    }
}
