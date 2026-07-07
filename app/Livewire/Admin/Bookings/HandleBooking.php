<?php

namespace App\Livewire\Admin\Bookings;

use App\Models\Booking;
use App\Models\BookingHandler;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class HandleBooking extends Component
{
    public Booking $booking;
    public $operationalUsers = [];
    
    // Form fields
    public $selected_user_id;
    public $notes;
    public $gdrive_folder_id;

    public function mount($id)
    {
        $this->booking = Booking::with([
            'user', 
            'packages', 
            'addons', 
            'dpOption', 
            'bookingHandlers.user', 
            'bookingHandlers.assigner'
        ])->findOrFail($id);
        
        // Fetch users who have 'staff' role
        $this->operationalUsers = User::whereHas('roles', function($q){
            $q->where('name', 'staff');
        })->get();
        
        $this->gdrive_folder_id = $this->booking->gdrive_folder_id;
    }

    public function assignHandler()
    {
        $this->validate([
            'selected_user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:255',
        ]);

        BookingHandler::create([
            'booking_id' => $this->booking->id,
            'user_id' => $this->selected_user_id,
            'assigned_by' => auth()->id(),
            'notes' => $this->notes,
        ]);

        $this->reset(['selected_user_id', 'notes']);
        
        // Refresh booking relationships
        $this->booking->load('bookingHandlers.user', 'bookingHandlers.assigner');
        
        session()->flash('message', 'Tim berhasil ditugaskan ke pesanan ini.');
    }

    public function removeHandler($handlerId)
    {
        $handler = BookingHandler::findOrFail($handlerId);
        $handler->delete();
        
        $this->booking->load('bookingHandlers.user', 'bookingHandlers.assigner');
        session()->flash('message', 'Penugasan tim berhasil dibatalkan.');
    }

    public function saveGDriveFolder()
    {
        $this->validate([
            'gdrive_folder_id' => 'required|string',
        ]);

        // Ekstrak ID dari URL jika admin menginputkan URL utuh
        $input = $this->gdrive_folder_id;
        if (str_contains($input, 'drive.google.com/drive/folders/')) {
            $parts = explode('folders/', $input);
            $idPart = explode('?', $parts[1] ?? '')[0]; // hapus query string jika ada
            $this->gdrive_folder_id = trim($idPart);
        }

        $this->booking->gdrive_folder_id = $this->gdrive_folder_id;
        $this->booking->save();
        
        session()->flash('message', 'ID Folder Google Drive berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.admin.bookings.handle-booking', [
            'title' => 'Kelola Tim & Pesanan'
        ]);
    }
}
