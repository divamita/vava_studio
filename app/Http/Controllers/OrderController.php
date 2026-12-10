<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create()
    {
        $cartIds = session()->get('cart', []);

        if (empty($cartIds)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $packages = Package::whereIn('id', $cartIds)
            ->where('is_active', 1)
            ->get();

        if ($packages->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $schedules = Schedule::where('status', 'available')
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        $total = $packages->sum('price');

        return view('orders.checkout', compact(
            'packages',
            'schedules',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $cartIds = session()->get('cart', []);

        if (empty($cartIds)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
            'schedule_ids' => ['required', 'array'],
            'schedule_ids.*' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        $packages = Package::whereIn('id', $cartIds)
            ->where('is_active', 1)
            ->get();

        if ($packages->count() !== count($cartIds)) {
            return redirect()->route('cart.index')
                ->with('error', 'Ada paket yang sudah tidak tersedia.');
        }

        if (count($validated['schedule_ids']) !== $packages->count()) {
            throw ValidationException::withMessages([
                'schedule_ids' => 'Pilih satu jadwal untuk setiap paket.',
            ]);
        }

        $order = DB::transaction(function () use ($validated, $packages) {
            $total = $packages->sum('price');

            $order = Order::create([
                'order_code' => 'VAD-ORD-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id(),
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($packages as $package) {
                $scheduleId = $validated['schedule_ids'][$package->id] ?? null;

                if (!$scheduleId) {
                    throw ValidationException::withMessages([
                        'schedule_ids' => 'Pilih jadwal untuk paket ' . $package->name . '.',
                    ]);
                }

                $schedule = Schedule::where('id', $scheduleId)
                    ->where('status', 'available')
                    ->whereDate('booking_date', '>=', today())
                    ->lockForUpdate()
                    ->first();

                if (!$schedule) {
                    throw ValidationException::withMessages([
                        'schedule_ids' => 'Salah satu jadwal sudah tidak tersedia. Silakan pilih jadwal lain.',
                    ]);
                }

                $schedule->update([
                    'status' => 'booked',
                ]);

                Booking::create([
                    'order_id' => $order->id,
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
            }

            Payment::create([
                'booking_id' => null,
                'order_id' => $order->id,
                'payment_method' => 'not_selected',
                'amount' => $total,
                'payment_status' => 'pending',
            ]);

            return $order;
        });

        session()->forget('cart');

        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Pesanan Berhasil Dibuat!',
            'message' => 'Pesanan ' . $order->order_code . ' berhasil dibuat. Silakan lanjutkan pembayaran.',
            'is_read' => false,
        ]);

        return redirect()
            ->route('payments.order.checkout', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.');
    }
}
