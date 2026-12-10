<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Checkout booking lama
    public function checkout($id)
    {
        $booking = Booking::with([
            'package',
            'schedule',
            'payment'
        ])
        ->where('user_id', Auth::id())
        ->findOrFail($id);

        return view('payments.checkout', compact('booking'));
    }

    // Menyimpan pembayaran booking lama
    public function store(Request $request, $id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($id);

        $payment = Payment::where('booking_id', $booking->id)
            ->firstOrFail();

        $validated = $request->validate([
            'payment_method' => ['required', 'in:bank_transfer,qris'],
            'proof_of_payment' => [
                'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'
            ],
        ]);

        $proofPath = $request->file('proof_of_payment')
            ->store('payment-proofs', 'public');

        $payment->update([
            'payment_method' => $validated['payment_method'],
            'proof_of_payment' => $proofPath,
            'payment_status' => 'waiting_verification',
        ]);

        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Bukti Pembayaran Berhasil Dikirim!',
            'message' => 'Bukti pembayaran booking ' . $booking->booking_code . ' berhasil diunggah dan menunggu verifikasi admin.',
            'is_read' => false,
        ]);

        return redirect()
            ->route('payments.checkout', $booking->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim!');
    }

    // Halaman pembayaran satu order
    public function orderCheckout($id)
    {
        $order = Order::with([
            'bookings.package',
            'bookings.schedule',
            'payment'
        ])
        ->where('user_id', Auth::id())
        ->findOrFail($id);

        return view('payments.order-checkout', compact('order'));
    }

    // Upload satu bukti pembayaran untuk seluruh order
    public function orderStore(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        $payment = Payment::where('order_id', $order->id)
            ->firstOrFail();

        if ($payment->payment_status !== 'pending') {
            return back()->with('error', 'Pembayaran sudah dikirim atau sedang diverifikasi.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:bank_transfer,qris'],
            'proof_of_payment' => [
                'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'
            ],
        ]);

        $proofPath = $request->file('proof_of_payment')
            ->store('payment-proofs', 'public');

        $payment->update([
            'payment_method' => $validated['payment_method'],
            'proof_of_payment' => $proofPath,
            'payment_status' => 'waiting_verification',
        ]);

        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Bukti Pembayaran Berhasil Dikirim!',
            'message' => 'Bukti pembayaran pesanan ' . $order->order_code . ' berhasil diunggah. Pesanan sedang menunggu verifikasi admin.',
            'is_read' => false,
        ]);

        return redirect()
            ->route('payments.order.checkout', $order->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }
}
