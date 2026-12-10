@extends('layouts.app')

@section('title', 'Keranjang Booking | VADIVA Studio')

@section('content')
<style>
    .cart-section { background:#fffdfc; min-height:70vh; padding:65px 0; }
    .cart-title { font-family:'Playfair Display',serif; color:#503c3b; }
    .cart-card { background:white; border:1px solid #f3e8e6; border-radius:15px; padding:24px; margin-bottom:16px; }
    .cart-price { color:#bd8297; font-weight:700; }
    .cart-btn { background:#bd8297; color:white; border:0; padding:13px 25px; border-radius:8px; text-decoration:none; }
    .cart-btn:hover { background:#a96880; color:white; }
    .cart-remove { background:#fff; color:#a96880; border:1px solid #bd8297; padding:8px 14px; border-radius:7px; }
</style>

<section class="cart-section">
    <div class="container">
        <div class="mb-4">
            <span style="color:#bd8297;letter-spacing:3px;font-size:11px;">VADIVA PHOTOGRAPHY STUDIO</span>
            <h1 class="cart-title mt-2">Keranjang Booking</h1>
            <p class="text-muted">Periksa paket pilihanmu sebelum melanjutkan checkout.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($packages->isEmpty())
            <div class="cart-card text-center py-5">
                <i class="bi bi-bag fs-1" style="color:#bd8297;"></i>
                <h4 class="cart-title mt-3">Keranjang Masih Kosong</h4>
                <p class="text-muted">Yuk, pilih paket fotografi favoritmu terlebih dahulu.</p>
                <a href="{{ route('packages.index') }}" class="cart-btn">LIHAT PAKET FOTO</a>
            </div>
        @else
            <div class="row">
                <div class="col-lg-8">
                    @foreach($packages as $package)
                        <div class="cart-card d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h5 class="cart-title mb-1">{{ $package->name }}</h5>
                                <div class="text-muted small">
                                    Durasi {{ $package->duration_minutes }} menit
                                </div>
                                <div class="cart-price mt-2">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <form action="{{ route('cart.remove', $package->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="cart-remove">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-4">
                    <div class="cart-card">
                        <h5 class="cart-title">Ringkasan Pesanan</h5>
                        <div class="d-flex justify-content-between mt-4">
                            <span class="text-muted">Jumlah paket</span>
                            <strong>{{ $packages->count() }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong class="cart-price">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>
                        <a href="{{ route('orders.create') }}" class="cart-btn d-block text-center">
                            LANJUT CHECKOUT
                        </a>
                        <a href="{{ route('packages.index') }}" class="d-block text-center mt-3 text-decoration-none" style="color:#bd8297;">
                            Tambah paket lainnya
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
