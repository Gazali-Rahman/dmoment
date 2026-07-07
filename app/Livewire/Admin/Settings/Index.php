<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $max_bookings_per_day;

    public function mount()
    {
        $this->max_bookings_per_day = Setting::where('key', 'max_bookings_per_day')->value('value') ?? 2;
    }

    public function save()
    {
        $this->validate([
            'max_bookings_per_day' => 'required|integer|min:1',
        ]);

        Setting::updateOrCreate(
            ['key' => 'max_bookings_per_day'],
            ['value' => $this->max_bookings_per_day]
        );

        session()->flash('message', 'Pengaturan berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.admin.settings.index', [
            'title' => 'Pengaturan Web'
        ]);
    }
}
