<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    // Dashboard admin
    public function index()
    {
        $this->checkAdmin();

        $totalBookings = Booking::count();

        $waitingPayments = Payment::where(
            'payment_status',
            'waiting_verification'
        )->count();

        $confirmedBookings = Booking::where(
            'status',
            'confirmed'
        )->count();

        $totalCustomers = Booking::distinct('user_id')
            ->count('user_id');

        $recentBookings = Booking::with([
            'user',
            'package',
            'schedule',
            'payment',
            'order.payment',
        ])->latest()->take(6)->get();

        // Grafik booking enam bulan terakhir
        $monthlyLabels = [];
        $monthlyBookings = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $monthlyLabels[] = $month->format('M Y');

            $monthlyBookings[] = Booking::whereYear(
                'created_at',
                $month->year
            )->whereMonth(
                'created_at',
                $month->month
            )->count();
        }

        // Data status booking
        $pendingBookings = Booking::where(
            'status',
            'pending'
        )->count();

        $confirmedCount = Booking::where(
            'status',
            'confirmed'
        )->count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'waitingPayments',
            'confirmedBookings',
            'totalCustomers',
            'recentBookings',
            'monthlyLabels',
            'monthlyBookings',
            'pendingBookings',
            'confirmedCount'
        ));
    }

    // Daftar booking admin
    public function bookings()
    {
        $this->checkAdmin();

        // Pesanan dari keranjang
        $orders = Order::with([
            'user',
            'payment',
            'bookings.package',
            'bookings.schedule',
        ])->latest()->get();

        // Booking lama yang tidak berasal dari keranjang
        $bookings = Booking::with([
            'user',
            'package',
            'schedule',
            'payment',
        ])
        ->whereNull('order_id')
        ->latest()
        ->get();

        return view('admin.bookings.index', compact(
            'orders',
            'bookings'
        ));
    }

    // Verifikasi pembayaran booking lama
    public function verifyPayment($id)
    {
        $this->checkAdmin();

        $booking = Booking::with('payment')
            ->findOrFail($id);

        abort_unless(
            $booking->payment &&
            $booking->payment->payment_status === 'waiting_verification',
            422
        );

        DB::transaction(function () use ($booking) {
            $booking->payment->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            $booking->update([
                'status' => 'confirmed',
            ]);

            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Pembayaran Berhasil Diverifikasi!',
                'message' => 'Pembayaran untuk booking ' .
                    $booking->booking_code .
                    ' sudah berhasil diverifikasi. Booking kamu sekarang telah dikonfirmasi. Terima kasih telah memilih VADIVA Studio!',
                'is_read' => false,
            ]);
        });

        return redirect()
            ->route('admin.bookings')
            ->with(
                'success',
                'Pembayaran berhasil diverifikasi! Booking telah dikonfirmasi.'
            );
    }

    // Verifikasi satu pembayaran untuk seluruh paket dalam order
    public function verifyOrderPayment($id)
    {
        $this->checkAdmin();

        $order = Order::with([
            'payment',
            'bookings',
        ])->findOrFail($id);

        abort_unless(
            $order->payment &&
            $order->payment->payment_status === 'waiting_verification',
            422
        );

        DB::transaction(function () use ($order) {
            $order->payment->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            $order->update([
                'status' => 'confirmed',
            ]);

            $order->bookings()->update([
                'status' => 'confirmed',
            ]);

            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pembayaran Berhasil Diverifikasi!',
                'message' => 'Pembayaran pesanan ' .
                    $order->order_code .
                    ' sudah diverifikasi. Seluruh booking dalam pesananmu telah dikonfirmasi. Terima kasih telah memilih VADIVA Studio!',
                'is_read' => false,
            ]);
        });

        return redirect()
            ->route('admin.bookings')
            ->with(
                'success',
                'Pembayaran pesanan berhasil diverifikasi!'
            );
    }
}
