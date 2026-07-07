<?php

namespace App\Livewire\Admin\Bookings;

use App\Models\Booking;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class AssignmentIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $status = ''; // default empty = all statuses

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Booking::with(['user', 'packages', 'bookingHandlers'])
            ->where('status', '!=', 'pending')
            ->latest('event_date');

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $bookings = $query->paginate(10);

        return view('livewire.admin.bookings.assignment-index', [
            'bookings' => $bookings,
            'title' => 'Penugasan Tim Operasional'
        ]);
    }
}
