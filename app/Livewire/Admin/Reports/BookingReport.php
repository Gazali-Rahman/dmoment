<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Booking;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class BookingReport extends Component
{
    public $status = '';
    public $search = '';
    public $isInvoiceModalOpen = false;
    public $invoiceUrl = '';

    public function viewInvoice($id)
    {
        $this->invoiceUrl = route('admin.invoice', $id);
        $this->isInvoiceModalOpen = true;
    }

    public function render()
    {
        $query = Booking::with(['user', 'packages', 'dpOption'])->latest();

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }

        if ($this->search !== '') {
            $query->where(function($q) {
                $q->where('client_name', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($uq) {
                      $uq->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $bookings = $query->get();

        return view('livewire.admin.reports.booking-report', [
            'title' => 'Laporan Pemesanan',
            'bookings' => $bookings,
        ]);
    }
}
