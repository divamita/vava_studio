@extends('layouts.app')

@section('title', 'Riwayat Booking | VADIVA Studio')

@section('content')

@php
    $paymentLabels = [
        'pending' => 'Belum Dibayar',
        'waiting_verification' => 'Menunggu Verifikasi Admin',
        'paid' => 'Lunas',
        'verified' => 'Pembayaran Terverifikasi',
        'rejected' => 'Pembayaran Ditolak',
    ];

    $bookingLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<style>
    .history-page {
        background: #faf6f1;
        min-height: 80vh;
        padding: 65px 20px;
        color: #59443c;
    }

    .history-container {
        max-width: 1100px;
        margin: auto;
    }

    .history-heading {
        text-align: center;
        margin-bottom: 45px;
    }

    .history-heading span {
        color: #a97980;
        font-size: 10px;
        letter-spacing: 4px;
        font-weight: 600;
    }

    .history-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        margin: 15px 0;
    }

    .history-heading p {
        color: #897c73;
        font-size: 13px;
    }

    .booking-card {
        background: #fffdfa;
        border-radius: 20px;
        padding: 27px;
        margin-bottom: 22px;
        box-shadow: 0 8px 25px rgba(79, 56, 47, .07);
        border: 1px solid #f0e7df;
    }

    .booking-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eee4dc;
    }

    .booking-code {
        font-size: 11px;
        color: #a97980;
        letter-spacing: 1px;
        font-weight: 600;
    }

    .booking-status {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 10px;
        background: #f5e8e8;
        color: #986d75;
        font-weight: 600;
    }

    .booking-status.confirmed {
        background: #e7f2e8;
        color: #56805d;
    }

    .booking-status.rejected,
    .booking-status.cancelled {
        background: #f8e3e0;
        color: #a44f47;
    }

    .booking-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
        padding: 23px 0;
    }

    .detail-label {
        font-size: 10px;
        color: #a18e83;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 13px;
        color: #59443c;
        font-weight: 600;
    }

    .booking-bottom {
        border-top: 1px solid #eee4dc;
        padding-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .payment-info {
        font-size: 11px;
        color: #897c73;
    }

    .payment-info strong {
        display: block;
        color: #59443c;
        font-size: 13px;
        margin-top: 5px;
    }

    .history-button {
        display: inline-block;
        background: #a97980;
        color: white;
        padding: 11px 20px;
        border-radius: 25px;
        font-size: 10px;
        text-decoration: none;
        transition: .3s;
        border: none;
        text-align: center;
    }

    .history-button:hover {
        background: #895c65;
        color: white;
        transform: translateY(-2px);
    }

    .empty-history {
        background: #fffdfa;
        padding: 55px 20px;
        text-align: center;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(79, 56, 47, .06);
    }

    .empty-history h3 {
        font-family: 'Playfair Display', serif;
        margin-bottom: 12px;
    }

    .empty-history p {
        color: #897c73;
        font-size: 13px;
        margin-bottom: 22px;
    }

    @media(max-width: 600px) {
        .history-page {
            padding: 40px 15px;
        }

        .history-heading h2 {
            font-size: 30px;
        }

        .booking-details {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .booking-card {
            padding: 20px;
        }

        .booking-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .history-button {
            width: 100%;
        }
    }
</style>

<div class="history-page">
    <div class="history-container">

        <div class="history-heading">
            <span>VADIVA STUDIO</span>
            <h2>Riwayat Booking Saya</h2>
            <p>Lihat dan pantau semua pemesanan sesi fotografi kamu.</p>
        </div>

        @if ($bookings->isEmpty())

            <div class="empty-history">
                <h3>Belum Ada Riwayat Booking</h3>
                <p>Kamu belum memiliki pemesanan sesi foto di VADIVA Studio.</p>

                <a href="{{ route('packages.index') }}" class="history-button">
                    LIHAT PAKET FOTO
                </a>
            </div>

        @else

            @foreach ($bookings as $booking)

                @php
                    $bookingStatus = strtolower($booking->status ?? 'pending');

                    // Pembayaran pesanan keranjang atau booking langsung.
                    $payment = $booking->order?->payment ?? $booking->payment;

                    $paymentStatus = strtolower(
                        $payment->payment_status ?? 'pending'
                    );
                @endphp

                <div class="booking-card">

                    <div class="booking-top">
                        <div>
                            <div class="booking-code">KODE BOOKING</div>
                            <strong>{{ $booking->booking_code }}</strong>
                        </div>

                        <span class="booking-status {{ $bookingStatus }}">
                            {{ $bookingLabels[$bookingStatus] ?? ucfirst($bookingStatus) }}
                        </span>
                    </div>

                    <div class="booking-details">

                        <div>
                            <div class="detail-label">Nama Paket</div>
                            <div class="detail-value">
                                {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                            </div>
                        </div>

                        <div>
                            <div class="detail-label">Tanggal Sesi Foto</div>
                            <div class="detail-value">
                                {{ $booking->schedule?->booking_date
                                    ? \Carbon\Carbon::parse($booking->schedule->booking_date)->translatedFormat('d F Y')
                                    : '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="detail-label">Waktu Sesi Foto</div>
                            <div class="detail-value">
                                @if ($booking->schedule)
                                    {{ substr($booking->schedule->start_time, 0, 5) }}

                                    @if ($booking->schedule->end_time)
                                        - {{ substr($booking->schedule->end_time, 0, 5) }}
                                    @endif
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="detail-label">Nama Pemesan</div>
                            <div class="detail-value">
                                {{ $booking->customer_name }}
                            </div>
                        </div>

                    </div>

                    <div class="booking-bottom">

                        <div class="payment-info">
                            Status Pembayaran

                            <strong>
                                {{ $paymentLabels[$paymentStatus] ?? ucfirst($paymentStatus) }}
                            </strong>

                            <div style="margin-top: 10px;">
                                Total:
                                <strong>
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                        {{-- Pembayaran belum dilakukan --}}
                        @if ($paymentStatus === 'pending')

                            @if ($booking->order_id)
                                <a href="{{ route('payments.order.checkout', $booking->order_id) }}"
                                   class="history-button">
                                    LANJUTKAN PEMBAYARAN
                                </a>
                            @else
                                <a href="{{ route('payments.checkout', $booking->id) }}"
                                   class="history-button">
                                    LANJUTKAN PEMBAYARAN
                                </a>
                            @endif

                        {{-- Pembayaran menunggu verifikasi --}}
                        @elseif ($paymentStatus === 'waiting_verification')

                            <span class="history-button">
                                MENUNGGU VERIFIKASI
                            </span>

                        {{-- Pembayaran sudah lunas --}}
                        @elseif ($paymentStatus === 'paid' || $paymentStatus === 'verified')

                            @if ($booking->order_id)
                                <a href="{{ route('receipts.order', $booking->order_id) }}"
                                   class="history-button">
                                    LIHAT STRUK
                                </a>
                            @else
                                <a href="{{ route('receipts.booking', $booking->id) }}"
                                   class="history-button">
                                    LIHAT STRUK
                                </a>
                            @endif

                        {{-- Pembayaran ditolak --}}
                        @elseif ($paymentStatus === 'rejected')

                            <span class="history-button">
                                PEMBAYARAN DITOLAK
                            </span>

                        @endif

                    </div>

                </div>

            @endforeach

        @endif

    </div>
</div>

@endsection
