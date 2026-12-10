@extends('layouts.app')

@section('title', 'Booking Management | VADIVA Studio')

@section('content')

<style>
    .booking-page {
        background: #fbf6f3;
        min-height: 100vh;
        padding: 45px 0 65px;
    }

    .booking-header {
        background: linear-gradient(120deg, #f0dce2, #f8ece8);
        border-radius: 28px;
        padding: 35px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(130, 83, 98, .09);
    }

    .booking-header::after {
        content: "";
        position: absolute;
        right: 0;
        top: 0;
        width: 38%;
        height: 100%;
        background:
            linear-gradient(90deg, transparent, rgba(255,255,255,.25)),
            url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80') center/cover;
        opacity: .55;
        mask-image: linear-gradient(to right, transparent, black);
    }

    .booking-header-content {
        position: relative;
        z-index: 1;
    }

    .booking-label {
        color: #a56e83;
        font-size: 11px;
        letter-spacing: 4px;
        font-weight: 700;
    }

    .booking-title {
        color: #49353d;
        font-family: Georgia, serif;
        font-size: 34px;
        margin: 10px 0;
    }

    .booking-subtitle {
        color: #806c72;
        margin: 0;
    }

    .booking-card {
        background: #fff;
        border: 1px solid #f1e6e5;
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 12px 35px rgba(91, 59, 68, .07);
        animation: fadeUp .6s ease both;
    }

    .booking-table {
        margin-bottom: 0;
        min-width: 950px;
    }

    .booking-table thead th {
        background: #fbf4f3;
        color: #8e6b76;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        font-weight: 700;
        padding: 17px 14px;
        border: none;
    }

    .booking-table thead th:first-child {
        border-radius: 12px 0 0 12px;
    }

    .booking-table thead th:last-child {
        border-radius: 0 12px 12px 0;
    }

    .booking-table tbody td {
        padding: 19px 14px;
        border-bottom: 1px solid #f5eeee;
        color: #5e4b51;
        font-size: 13px;
        vertical-align: middle;
    }

    .booking-table tbody tr {
        transition: .25s ease;
    }

    .booking-table tbody tr:hover {
        background: #fff9f8;
    }

    .booking-code {
        color: #a66f83;
        font-weight: 700;
        white-space: nowrap;
    }

    .customer-name {
        color: #49353d;
        font-weight: 700;
    }

    .customer-phone {
        color: #a18d92;
        font-size: 11px;
    }

    .package-item {
        padding: 7px 0;
        border-bottom: 1px dashed #f0e4e5;
    }

    .package-item:last-child {
        border-bottom: none;
    }

    .package-name {
        color: #66515a;
        font-weight: 700;
    }

    .package-schedule {
        display: block;
        color: #a18d92;
        font-size: 11px;
        margin-top: 3px;
    }

    .status-pill {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-paid {
        background: #e5f2e9;
        color: #4d8660;
    }

    .status-waiting {
        background: #fff0d9;
        color: #a9782e;
    }

    .status-pending {
        background: #f0edf0;
        color: #82747e;
    }

    .proof-button {
        display: inline-block;
        text-decoration: none;
        color: #a66f83;
        background: #f9edf1;
        padding: 8px 13px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
        transition: .25s;
        white-space: nowrap;
    }

    .proof-button:hover {
        background: #a66f83;
        color: white;
        transform: translateY(-2px);
    }

    .verify-button {
        background: #b77d91;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 9px 13px;
        font-size: 11px;
        font-weight: 700;
        transition: .25s;
        white-space: nowrap;
    }

    .verify-button:hover {
        background: #986176;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(152, 97, 118, .2);
    }

    .confirmed-text {
        color: #5c9870;
        font-size: 12px;
        font-weight: 700;
    }

    .waiting-text {
        color: #a18d92;
        font-size: 12px;
    }

    .back-button {
        display: inline-block;
        text-decoration: none;
        color: #8d6875;
        background: #f8edef;
        border-radius: 12px;
        padding: 11px 18px;
        font-size: 12px;
        font-weight: 700;
        transition: .25s;
    }

    .back-button:hover {
        background: #eed9e0;
        color: #795263;
        transform: translateY(-2px);
    }

    .empty-booking {
        padding: 45px 15px !important;
        color: #a18d92 !important;
    }

    .alert-vadiva {
        border: none;
        border-radius: 15px;
        background: #e8f3e9;
        color: #4e805b;
        padding: 15px 20px;
    }

    .section-heading {
        color: #49353d;
        font-family: Georgia, serif;
        font-size: 20px;
        margin-bottom: 5px;
    }

    .section-description {
        color: #a18d92;
        font-size: 12px;
    }

    .total-price {
        color: #a66f83;
        font-weight: 700;
        white-space: nowrap;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .booking-header {
            padding: 27px 23px;
        }

        .booking-header::after {
            opacity: .2;
            width: 55%;
        }

        .booking-title {
            font-size: 27px;
        }

        .booking-card {
            padding: 15px;
        }
    }
</style>

<div class="booking-page">
    <div class="container">

        {{-- HEADER --}}
        <div class="booking-header">
            <div class="booking-header-content">
                <div class="booking-label">VADIVA STUDIO</div>
                <h2 class="booking-title">Booking Management</h2>
                <p class="booking-subtitle">
                    Kelola pesanan customer dan verifikasi pembayaran.
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-vadiva mb-4">
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mb-4" style="border:none; border-radius:15px;">
                {{ session('error') }}
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="booking-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="section-heading">Ringkasan Pemesanan</h5>
                    <small class="section-description">
                        Daftar pesanan keranjang dan booking langsung customer.
                    </small>
                </div>

                <span class="status-pill status-pending">
                    {{ $orders->count() + $bookings->count() }} Total Pesanan
                </span>
            </div>
        </div>

        {{-- PESANAN DARI KERANJANG --}}
        <div class="booking-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="section-heading">Pesanan Keranjang</h5>
                    <small class="section-description">
                        Satu pesanan dapat berisi beberapa paket dengan satu pembayaran.
                    </small>
                </div>

                <span class="status-pill status-pending">
                    {{ $orders->count() }} Pesanan
                </span>
            </div>

            <div class="table-responsive">
                <table class="table booking-table align-middle">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Customer</th>
                            <th>Paket & Jadwal</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($orders as $order)
                            @php
                                $firstBooking = $order->bookings->first();
                                $payment = $order->payment;
                                $customerName = $firstBooking?->customer_name
                                    ?? $order->user?->name
                                    ?? 'Customer';
                                $customerPhone = $firstBooking?->customer_phone ?? '-';
                            @endphp

                            <tr>
                                <td>
                                    <span class="booking-code">
                                        {{ $order->order_code }}
                                    </span>
                                    <div class="customer-phone mt-1">
                                        {{ $order->created_at->format('d M Y') }}
                                    </div>
                                </td>

                                <td>
                                    <div class="customer-name">
                                        {{ $customerName }}
                                    </div>
                                    <div class="customer-phone">
                                        {{ $customerPhone }}
                                    </div>
                                </td>

                                <td>
                                    @forelse ($order->bookings as $booking)
                                        <div class="package-item">
                                            <span class="package-name">
                                                {{ $booking->package?->name ?? 'Paket tidak tersedia' }}
                                            </span>

                                            <span class="package-schedule">
                                                @if ($booking->schedule)
                                                    {{ \Carbon\Carbon::parse($booking->schedule->booking_date)->format('d M Y') }}
                                                    @if ($booking->schedule->start_time)
                                                        · {{ $booking->schedule->start_time }}
                                                    @endif
                                                @else
                                                    Jadwal tidak tersedia
                                                @endif
                                            </span>
                                        </div>
                                    @empty
                                        <span class="waiting-text">
                                            Belum ada detail paket.
                                        </span>
                                    @endforelse
                                </td>

                                <td>
                                    <span class="total-price">
                                        Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($payment)
                                        <div class="mb-2" style="font-size:12px;">
                                            {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                        </div>

                                        @if ($payment->payment_status === 'paid')
                                            <span class="status-pill status-paid">
                                                Lunas
                                            </span>
                                        @elseif ($payment->payment_status === 'waiting_verification')
                                            <span class="status-pill status-waiting">
                                                Menunggu Verifikasi
                                            </span>
                                        @else
                                            <span class="status-pill status-pending">
                                                {{ ucfirst(str_replace('_', ' ', $payment->payment_status)) }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="waiting-text">
                                            Belum ada pembayaran
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($payment && $payment->proof_of_payment)
                                        <a href="{{ asset('storage/' . $payment->proof_of_payment) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="proof-button">
                                            Lihat Bukti ↗
                                        </a>
                                    @else
                                        <span class="waiting-text">
                                            Belum diunggah
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($payment && $payment->payment_status === 'waiting_verification')
                                        <form action="{{ route('admin.orders.verify', $order->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Verifikasi pembayaran pesanan ini? Semua paket dalam pesanan akan dikonfirmasi.')">
                                            @csrf

                                            <button type="submit" class="verify-button">
                                                Verifikasi
                                            </button>
                                        </form>

                                    @elseif ($payment && $payment->payment_status === 'paid')
                                        <span class="confirmed-text">
                                            ✓ Terkonfirmasi
                                        </span>

                                    @else
                                        <span class="waiting-text">
                                            Menunggu pembayaran
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center empty-booking">
                                    <div style="font-size:30px; margin-bottom:10px;">♡</div>
                                    <strong>Belum ada pesanan keranjang</strong>
                                    <div class="mt-1">
                                        Pesanan dari keranjang customer akan muncul di sini.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- BOOKING LAMA --}}
        <div class="booking-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="section-heading">Booking Langsung</h5>
                    <small class="section-description">
                        Pemesanan satu paket melalui fitur booking lama.
                    </small>
                </div>

                <span class="status-pill status-pending">
                    {{ $bookings->count() }} Booking
                </span>
            </div>

            <div class="table-responsive">
                <table class="table booking-table align-middle">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Customer</th>
                            <th>Paket</th>
                            <th>Pembayaran</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="booking-code">
                                        {{ $booking->booking_code }}
                                    </span>
                                </td>

                                <td>
                                    <div class="customer-name">
                                        {{ $booking->customer_name }}
                                    </div>
                                    <div class="customer-phone">
                                        {{ $booking->customer_phone }}
                                    </div>
                                </td>

                                <td>
                                    <strong style="color:#66515a;">
                                        {{ $booking->package?->name ?? 'Paket tidak tersedia' }}
                                    </strong>
                                </td>

                                <td>
                                    @if ($booking->payment)
                                        <div class="mb-2" style="font-size:12px;">
                                            {{ ucfirst(str_replace('_', ' ', $booking->payment->payment_method)) }}
                                        </div>

                                        @if ($booking->payment->payment_status === 'paid')
                                            <span class="status-pill status-paid">
                                                Lunas
                                            </span>
                                        @elseif ($booking->payment->payment_status === 'waiting_verification')
                                            <span class="status-pill status-waiting">
                                                Menunggu Verifikasi
                                            </span>
                                        @else
                                            <span class="status-pill status-pending">
                                                {{ ucfirst(str_replace('_', ' ', $booking->payment->payment_status)) }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="waiting-text">
                                            Belum ada pembayaran
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($booking->payment && $booking->payment->proof_of_payment)
                                        <a href="{{ asset('storage/' . $booking->payment->proof_of_payment) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="proof-button">
                                            Lihat Bukti ↗
                                        </a>
                                    @else
                                        <span class="waiting-text">
                                            Belum diunggah
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($booking->payment && $booking->payment->payment_status === 'waiting_verification')
                                        <form action="{{ route('admin.bookings.verify', $booking->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Verifikasi pembayaran booking ini?')">
                                            @csrf

                                            <button type="submit" class="verify-button">
                                                Verifikasi
                                            </button>
                                        </form>

                                    @elseif ($booking->payment && $booking->payment->payment_status === 'paid')
                                        <span class="confirmed-text">
                                            ✓ Terkonfirmasi
                                        </span>

                                    @else
                                        <span class="waiting-text">
                                            Menunggu pembayaran
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center empty-booking">
                                    <div style="font-size:30px; margin-bottom:10px;">♡</div>
                                    <strong>Belum ada booking langsung</strong>
                                    <div class="mt-1">
                                        Booking langsung customer akan muncul di sini.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="back-button">
                    ← Kembali ke Dashboard
                </a>
            </div>

        </div>

    </div>
</div>

@endsection
