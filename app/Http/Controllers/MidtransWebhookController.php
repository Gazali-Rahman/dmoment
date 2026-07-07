<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $notification = $request->all();

            $orderId = $notification['order_id'] ?? null;
            $transactionStatus = $notification['transaction_status'] ?? null;

            if (!$orderId || !$transactionStatus) {
                return response()->json(['message' => 'Invalid payload'], 400);
            }

            $payment = Payment::with('booking')->where('midtrans_order_id', $orderId)->first();

            if (!$payment) {
                return response()->json(['message' => 'Payment not found'], 404);
            }

            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                $payment->update(['status' => 'settlement']);

                if ($payment->booking) {
                    $booking = $payment->booking;
                    
                    // Hitung total semua payment yang sudah lunas (termasuk yang baru saja diupdate)
                    $paidAmount = $booking->payments()->where('status', 'settlement')->sum('amount');
                    
                    if ($paidAmount >= $booking->total_price) {
                        $booking->update(['status' => 'completed']);
                    } else {
                        $booking->update(['status' => 'dp_paid']);
                    }
                }
            } elseif ($transactionStatus == 'expire' || $transactionStatus == 'cancel' || $transactionStatus == 'deny') {
                $payment->update(['status' => 'expire']);
            }

            return response()->json(['message' => 'Webhook handled successfully']);
        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }
}
