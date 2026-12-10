<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    // Struk untuk pesanan dari keranjang
    public function order(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load([
            'user',
            'bookings.package',
            'bookings.schedule',
            'payment',
        ]);

        abort_unless(
            $order->payment &&
            $order->payment->payment_status === 'paid',
            403,
            'Struk tersedia setelah pembayaran lunas.'
        );

        return view('receipts.show', [
            'order' => $order,
            'booking' => null,
            'payment' => $order->payment,
        ]);
    }

    // Struk untuk booking langsung satu paket
    public function booking(Booking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        // Booking yang berasal dari keranjang menggunakan struk Order.
        abort_unless(is_null($booking->order_id), 404);

        $booking->load([
            'user',
            'package',
            'schedule',
            'payment',
        ]);

        abort_unless(
            $booking->payment &&
            $booking->payment->payment_status === 'paid',
            403,
            'Struk tersedia setelah pembayaran lunas.'
        );

        return view('receipts.show', [
            'order' => null,
            'booking' => $booking,
            'payment' => $booking->payment,
        ]);
    }
}