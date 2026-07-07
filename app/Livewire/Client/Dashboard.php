<?php

namespace App\Livewire\Client;

use App\Models\Booking;
use App\Models\Payment;
use Livewire\Component;
use Livewire\Attributes\Title;
use Illuminate\Support\Str;

#[Title('Dashboard Klien - Dmoment')]
class Dashboard extends Component
{
    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    }

    public function payRemaining($bookingId)
    {
        $booking = Booking::with('payments')->findOrFail($bookingId);
        
        // Pastikan hanya pemilik yang bisa membayar
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Kalkulasi jumlah yang sudah dibayar
        $paidAmount = $booking->payments->where('status', 'settlement')->sum('amount');
        $remainingAmount = $booking->total_price - $paidAmount;

        if ($remainingAmount <= 0) {
            $this->addError('payment', 'Tagihan sudah lunas.');
            return;
        }

        // Buat atau perbarui record pembayaran pelunasan (mencegah duplikasi)
        $orderId = 'TRX-' . time() . '-' . Str::random(5);
        $payment = Payment::updateOrCreate(
            [
                'booking_id' => $booking->id,
                'type' => 'final',
                'status' => 'pending'
            ],
            [
                'midtrans_order_id' => $orderId,
                'amount' => $remainingAmount,
                'status' => 'pending'
            ]
        );

        // Integrasi dengan Midtrans
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $remainingAmount,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Simpan token
            $payment->update(['snap_token' => $snapToken]);
            
            // Dispatch browser event untuk membuka Snap Pop-up
            $this->dispatch('open-snap', token: $snapToken);
        } catch (\Exception $e) {
            $this->addError('payment', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function retryBookingPayment($bookingId)
    {
        $booking = Booking::with(['payments' => function($q) {
            $q->where('status', 'pending')->latest();
        }])->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            $this->addError('payment', 'Hanya pesanan pending yang dapat diulang pembayarannya.');
            return;
        }

        $payment = $booking->payments->first();
        if (!$payment) {
            $this->addError('payment', 'Data pembayaran tidak ditemukan.');
            return;
        }

        // Generate new order_id and token
        $orderId = 'TRX-' . time() . '-' . Str::random(5);
        $payment->update([
            'midtrans_order_id' => $orderId
        ]);

        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $booking->client_name ?? auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $payment->update(['snap_token' => $snapToken]);
            $this->dispatch('open-snap', token: $snapToken);
        } catch (\Exception $e) {
            $this->addError('payment', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function cancelBooking($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        if ($booking->user_id !== auth()->id()) abort(403);
        
        if ($booking->status === 'pending') {
            $booking->update(['status' => 'cancelled']);
            $booking->payments()->where('status', 'pending')->update(['status' => 'failed']);
            session()->flash('message', 'Pesanan berhasil dibatalkan.');
        }
    }

    public function render()
    {
        $bookings = Booking::where('user_id', auth()->id())
                    ->with(['packages', 'addOns', 'payments' => function($q) {
                        $q->latest();
                    }])
                    ->latest()
                    ->get();

        return view('livewire.client.dashboard', [
            'bookings' => $bookings
        ])->layout('components.layouts.app');
    }
}
