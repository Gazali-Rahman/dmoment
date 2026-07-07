<?php

namespace App\Livewire\Client;

use App\Models\Package;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Home - Dmoment Photography')]
class Home extends Component
{
    public function bookPackage($packageId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return redirect()->route('booking.form', $packageId);
    }

    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    }

    public function render()
    {
        $packages = Package::where('is_active', true)->get();
        
        return view('livewire.client.home', compact('packages'))->layout('components.layouts.app');
    }
}
