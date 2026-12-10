@extends('layouts.app')

@section('title', 'Pembayaran Pesanan | VADIVA Studio')

@section('content')
<style>
    .payment-section { background:#fffdfc; padding:60px 0; min-height:70vh; }
    .payment-card { background:white; border:1px solid #f3e8e6; border-radius:16px; padding:30px; }
    .payment-title { font-family:'Playfair Display',serif; color:#503c3b; }
    .payment-total { color:#bd8297; font-size:25px; font-weight:700; }
    .payment-btn { background:#bd8297; color:white; border:0; border-radius:8px; padding:14px 25px; }
    .payment-btn:hover { background:#a96880; color:white; }
</style>

<section class="payment-section">
    <div class="container">
        <span style="color:#bd8297;letter-spacing:3px;font-size:11px;">VADIVA PHOTOGRAPHY STUDIO</span>
        <h1 class="payment-title mt-2 mb-4">Pembayaran Pesanan</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="row">
            <div class="col-lg-7">
                <div class="payment-card mb-4">
                    <h5 class="payment-title mb-3">Detail Pesanan</h5>
                    <p class="text-muted mb-1">Kode Pesanan</p>
                    <h5>{{ $order->order_code }}</h5>
                    <hr>

                    @foreach($order->bookings as $booking)
                        <div class="d-flex justify-content-between gap-3 mb-3">
                            <div>
                                <strong>{{ $booking->package->name }}</strong>
                                <div class="text-muted small">
                                    {{ \Carbon\Carbon::parse($booking->schedule->booking_date)->format('d/m/Y') }}
                                    · {{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }}
                                </div>
                            </div>
                            <strong>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total Pembayaran</strong>
                        <span class="payment-total">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="payment-card">
                    <h5 class="payment-title mb-3">Kirim Bukti Pembayaran</h5>

                    @if($order->payment && $order->payment->payment_status === 'waiting_verification')
                        <div class="alert alert-info">
                            Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin.
                        </div>
                    @elseif($order->payment && $order->payment->payment_status === 'paid')
                        <div class="alert alert-success">
                            Pembayaran pesanan ini sudah diverifikasi.
                        </div>
                    @elseif($order->payment)
                        <form action="{{ route('payments.order.store', $order->id) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="">Pilih metode pembayaran</option>
                                    <option value="bank_transfer">Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bukti Pembayaran</label>
                                <input type="file" name="proof_of_payment"
                                    class="form-control" accept=".jpg,.jpeg,.png" required>
                                <small class="text-muted">Format JPG atau PNG, maksimal 2 MB.</small>
                            </div>

                            <button type="submit" class="payment-btn w-100">
                                KIRIM BUKTI PEMBAYARAN
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <a href="{{ route('bookings.history') }}"
            class="text-decoration-none d-inline-block mt-4"
            style="color:#bd8297;">
            <i class="bi bi-arrow-left me-2"></i> Lihat riwayat booking
        </a>
    </div>
</section>
@endsection
