<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Booking;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class ReceivableReport extends Component
{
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
        // Laporan piutang: Booking yang belum lunas (asumsi status dp_paid)
        $query = Booking::with(['user', 'packages', 'dpOption', 'payments'])
            ->where('status', 'dp_paid')
            ->latest();

        if ($this->search !== '') {
            $query->where(function($q) {
                $q->where('client_name', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($uq) {
                      $uq->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $bookings = $query->get()->map(function($booking) {
            $total_paid = $booking->payments->where('status', 'settlement')->sum('amount');
            $remaining = $booking->total_price - $total_paid;
            
            $booking->total_paid = $total_paid;
            $booking->remaining_debt = $remaining;
            return $booking;
        })->filter(function($booking) {
            // Hanya tampilkan jika masih ada sisa tagihan
            return $booking->remaining_debt > 0;
        });

        return view('livewire.admin.reports.receivable-report', [
            'title' => 'Laporan Piutang',
            'bookings' => $bookings,
        ]);
    }
}
