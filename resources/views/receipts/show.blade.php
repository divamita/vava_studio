@extends('layouts.app')

@section('title', 'Struk Pembayaran | VADIVA Studio')

@section('content')

@php
    $items = $order ? $order->bookings : collect([$booking]);

    $customerName = $order
        ? ($items->first()?->customer_name ?? '-')
        : ($booking->customer_name ?? '-');

    $customerPhone = $order
        ? ($items->first()?->customer_phone ?? '-')
        : ($booking->customer_phone ?? '-');

    $transactionCode = $order
        ? $order->order_code
        : $booking->booking_code;

    $transactionDate = $order
        ? $order->created_at
        : $booking->created_at;

    $total = $order
        ? $order->total_price
        : $booking->total_price;

    $methodLabels = [
        'qris' => 'QRIS',
        'bank_transfer' => 'Transfer Bank',
    ];

    $paymentMethod = $methodLabels[$payment->payment_method]
        ?? ucfirst(str_replace('_', ' ', $payment->payment_method));
@endphp

<style>
    .receipt-page {
        background: #faf6f1;
        min-height: 85vh;
        padding: 55px 15px;
        color: #59443c;
    }

    .receipt-paper {
        max-width: 760px;
        margin: auto;
        background: #fffdfa;
        padding: 45px;
        border: 1px solid #eee4dc;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(79, 56, 47, .07);
    }

    .receipt-brand {
        text-align: center;
        padding-bottom: 25px;
        border-bottom: 1px solid #eee4dc;
    }

    .receipt-brand svg {
        width: 42px;
        height: 42px;
        color: #a97980;
        margin-bottom: 8px;
    }

    .receipt-brand h2 {
        font-family: 'Playfair Display', serif;
        letter-spacing: 2px;
        margin: 0;
    }

    .receipt-brand p {
        color: #a18e83;
        font-size: 11px;
        letter-spacing: 2px;
        margin-top: 8px;
    }

    .receipt-title {
        text-align: center;
        margin: 28px 0;
    }

    .receipt-title h3 {
        font-family: 'Playfair Display', serif;
        font-size: 27px;
    }

    .paid-label {
        display: inline-block;
        background: #e7f2e8;
        color: #56805d;
        padding: 7px 20px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .receipt-section {
        margin-top: 28px;
    }

    .receipt-section h5 {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #a97980;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .receipt-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px dashed #eee4dc;
        font-size: 13px;
    }

    .receipt-row span:first-child {
        color: #897c73;
    }

    .receipt-row strong {
        text-align: right;
        overflow-wrap: anywhere;
    }

    .receipt-item {
        background: #fdf7f5;
        border: 1px solid #f0e7df;
        border-radius: 12px;
        padding: 17px;
        margin-bottom: 13px;
    }

    .receipt-item h6 {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .receipt-total {
        margin-top: 25px;
        padding: 20px;
        background: #fdf2f5;
        border-radius: 13px;
    }

    .receipt-total .receipt-row {
        border: none;
        padding: 4px 0;
    }

    .receipt-total .grand-total {
        font-size: 19px;
        color: #a97980;
        font-weight: 700;
    }

    .receipt-note {
        text-align: center;
        color: #897c73;
        font-size: 12px;
        line-height: 1.8;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #eee4dc;
    }

    .receipt-actions {
        max-width: 760px;
        margin: 22px auto 0;
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .receipt-btn {
        border: none;
        border-radius: 25px;
        padding: 12px 24px;
        font-size: 12px;
        text-decoration: none;
        cursor: pointer;
    }

    .receipt-btn.primary {
        background: #a97980;
        color: white;
    }

    .receipt-btn.secondary {
        background: #eee4dc;
        color: #59443c;
    }

    @media(max-width: 600px) {
        .receipt-page {
            padding: 25px 10px;
        }

        .receipt-paper {
            padding: 25px 18px;
        }

        .receipt-row {
            font-size: 12px;
        }
    }

    @media print {
        body {
            background: white !important;
        }

        nav, footer,
        .receipt-actions {
            display: none !important;
        }

        .receipt-page {
            background: white !important;
            padding: 0 !important;
            min-height: auto;
        }

        .receipt-paper {
            max-width: 100%;
            border: none;
            box-shadow: none;
            border-radius: 0;
            padding: 15px;
        }

        @page {
            size: A4;
            margin: 15mm;
        }
    }
</style>

<div class="receipt-page">

    <div class="receipt-paper">

        <div class="receipt-brand">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="6" width="18" height="14" rx="3"/>
                <path d="M8 6l1.5-2h5L16 6"/>
                <circle cx="12" cy="13" r="4"/>
            </svg>

            <h2>VADIVA STUDIO</h2>
            <p>CAPTURE YOUR BEAUTIFUL MOMENTS</p>
        </div>

        <div class="receipt-title">
            <h3>Struk Pembayaran</h3>
            <span class="paid-label">PEMBAYARAN LUNAS</span>
        </div>

        <div class="receipt-section">
            <h5>Informasi Transaksi</h5>

            <div class="receipt-row">
                <span>Kode Transaksi</span>
                <strong>{{ $transactionCode }}</strong>
            </div>

            <div class="receipt-row">
                <span>Tanggal Pemesanan</span>
                <strong>{{ $transactionDate?->format('d/m/Y H:i') ?? '-' }}</strong>
            </div>

            <div class="receipt-row">
                <span>Tanggal Pembayaran</span>
                <strong>{{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}</strong>
            </div>

            <div class="receipt-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $paymentMethod }}</strong>
            </div>

            <div class="receipt-row">
                <span>Status</span>
                <strong style="color: #56805d;">LUNAS</strong>
            </div>
        </div>

        <div class="receipt-section">
            <h5>Informasi Pelanggan</h5>

            <div class="receipt-row">
                <span>Nama Pemesan</span>
                <strong>{{ $customerName }}</strong>
            </div>

            <div class="receipt-row">
                <span>Nomor Telepon</span>
                <strong>{{ $customerPhone }}</strong>
            </div>

            <div class="receipt-row">
                <span>Email</span>
                <strong>{{ $order?->user?->email ?? $booking?->user?->email ?? '-' }}</strong>
            </div>
        </div>

        <div class="receipt-section">
            <h5>Rincian Paket Foto</h5>

            @foreach ($items as $item)
                <div class="receipt-item">
                    <h6>{{ $item->package->name ?? 'Paket tidak tersedia' }}</h6>

                    <div class="receipt-row">
                        <span>Kode Booking</span>
                        <strong>{{ $item->booking_code }}</strong>
                    </div>

                    <div class="receipt-row">
                        <span>Tanggal Sesi</span>
                        <strong>
                            {{ $item->schedule?->booking_date
                                ? \Carbon\Carbon::parse($item->schedule->booking_date)->format('d/m/Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="receipt-row">
                        <span>Waktu Sesi</span>
                        <strong>
                            @if ($item->schedule)
                                {{ substr($item->schedule->start_time, 0, 5) }}
                                @if ($item->schedule->end_time)
                                    - {{ substr($item->schedule->end_time, 0, 5) }}
                                @endif
                            @else
                                -
                            @endif
                        </strong>
                    </div>

                    <div class="receipt-row">
                        <span>Harga Paket</span>
                        <strong>
                            Rp {{ number_format($item->total_price, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="receipt-total">
            <div class="receipt-row">
                <span>Total Pembayaran</span>
                <strong class="grand-total">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <div class="receipt-note">
            Terima kasih telah mempercayakan momen spesialmu kepada
            <strong>VADIVA Studio</strong>.<br>
            Simpan struk ini sebagai bukti pembayaran yang sah.
        </div>

    </div>

    <div class="receipt-actions">
        <button onclick="window.print()" class="receipt-btn primary">
            CETAK / UNDUH PDF
        </button>

        <a href="{{ route('bookings.history') }}"
           class="receipt-btn secondary">
            KEMBALI KE RIWAYAT
        </a>
    </div>

</div>

@endsection