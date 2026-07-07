<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_packages' => Package::count(),
            'total_users' => User::count(),
        ];

        $recent_bookings = Booking::with(['user', 'packages'])->latest()->take(5)->get();

        return view('livewire.admin.dashboard', [
            'title' => 'Dashboard Utama',
            'stats' => $stats,
            'recent_bookings' => $recent_bookings
        ]);
    }
}
