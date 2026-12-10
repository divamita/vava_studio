<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function history()
    {
        $bookings = Booking::with([
            'package',
            'schedule',
            'payment',
            'order.payment',
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view('customer.history', compact('bookings'));
    }
    public function create($slug)
    {
        $package = Package::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $schedules = Schedule::where('status', 'available')
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        return view('bookings.create', compact(
            'package',
            'schedules'
        ));
    }

    public function store(Request $request, $slug)
    {
        $package = Package::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $validated = $request->validate([
            'schedule_id' => ['required', 'integer'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
        ]);

        $booking = DB::transaction(function () use (
            $validated,
            $package
        ) {
            $schedule = Schedule::where('id', $validated['schedule_id'])
                ->where('status', 'available')
                ->whereDate('booking_date', '>=', today())
                ->lockForUpdate()
                ->firstOrFail();

            $schedule->update([
                'status' => 'booked',
            ]);

            $booking = Booking::create([
                'booking_code' => 'VAD-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id(),
                'package_id' => $package->id,
                'schedule_id' => $schedule->id,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'notes' => $validated['notes'] ?? null,
                'total_price' => $package->price,
                'status' => 'pending',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => 'not_selected',
                'amount' => $package->price,
                'payment_status' => 'pending',
            ]);

            return $booking;
        });

        // Membuat notifikasi booking untuk pelanggan
        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Booking Berhasil Dibuat!',
            'message' => 'Booking kamu dengan kode ' . $booking->booking_code . ' berhasil dibuat. Silakan lanjutkan pembayaran untuk mengonfirmasi pesananmu.',
            'is_read' => false,
        ]);

        return redirect()
            ->route('payments.checkout', $booking->id)
            ->with('success', 'Booking berhasil dibuat! Silakan lanjutkan pembayaran.');
    }
}
