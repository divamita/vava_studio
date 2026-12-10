@extends('layouts.app')

@section('title', 'Checkout Pesanan | VADIVA Studio')

@section('content')
<style>
    .checkout-section { background:#fffdfc; padding:60px 0; min-height:70vh; }
    .checkout-title { font-family:'Playfair Display',serif; color:#503c3b; }
    .checkout-card { background:white; border:1px solid #f3e8e6; border-radius:15px; padding:25px; margin-bottom:20px; }
    .checkout-label { color:#897b77; font-size:13px; margin-bottom:7px; }
    .checkout-input { border:1px solid #eadbd8; border-radius:8px; padding:12px; }
    .checkout-input:focus { border-color:#bd8297; box-shadow:0 0 0 .2rem rgba(189,130,151,.12); }
    .checkout-btn { background:#bd8297; color:white; border:0; border-radius:8px; padding:14px 25px; font-weight:600; }
    .checkout-btn:hover { background:#a96880; }
    .package-price { color:#bd8297; font-weight:700; }
</style>

<section class="checkout-section">
    <div class="container">
        <span style="color:#bd8297;letter-spacing:3px;font-size:11px;">VADIVA PHOTOGRAPHY STUDIO</span>
        <h1 class="checkout-title mt-2 mb-4">Checkout Pesanan</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-lg-7">
                    <div class="checkout-card">
                        <h5 class="checkout-title mb-4">Data Pemesan</h5>

                        <div class="mb-3">
                            <label class="checkout-label">Nama Lengkap</label>
                            <input type="text" name="customer_name" class="form-control checkout-input"
                                value="{{ old('customer_name', auth()->user()->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="checkout-label">Nomor WhatsApp</label>
                            <input type="text" name="customer_phone" class="form-control checkout-input"
                                value="{{ old('customer_phone') }}" placeholder="Contoh: 081234567890" required>
                        </div>

                        <div class="mb-3">
                            <label class="checkout-label">Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control checkout-input" rows="3"
                                placeholder="Tambahkan permintaan khusus jika ada">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h5 class="checkout-title mb-4">Pilih Jadwal Setiap Paket</h5>
                        <p class="text-muted small">Setiap paket harus memiliki jadwal sesi masing-masing.</p>

                        @foreach($packages as $package)
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    {{ $package->name }}
                                </label>

                                <select name="schedule_ids[{{ $package->id }}]"
                                    class="form-select checkout-input" required>
                                    <option value="">-- Pilih tanggal dan jam --</option>

                                    @foreach($schedules as $schedule)
                                        <option value="{{ $schedule->id }}"
                                            {{ old('schedule_ids.' . $package->id) == $schedule->id ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::parse($schedule->booking_date)->format('d/m/Y') }}
                                            | {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                            - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="checkout-card">
                        <h5 class="checkout-title mb-4">Ringkasan Pesanan</h5>

                        @foreach($packages as $package)
                            <div class="d-flex justify-content-between gap-3 mb-3">
                                <span>{{ $package->name }}</span>
                                <strong class="package-price text-nowrap">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </strong>
                            </div>
                        @endforeach

                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total Pembayaran</strong>
                            <strong class="package-price">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <button type="submit" class="checkout-btn w-100">
                            BUAT PESANAN & LANJUT BAYAR
                        </button>

                        <a href="{{ route('cart.index') }}"
                            class="d-block text-center mt-3 text-decoration-none"
                            style="color:#bd8297;">
                            Kembali ke keranjang
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
