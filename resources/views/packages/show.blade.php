@extends('layouts.app')

@section('title', $package->name . ' | VADIVA Studio')

@section('content')

@php
    $packageImages = [
        'Personal Signature' => 'personal.jpg',
        'Graduation Memories' => 'graduation.jpg',
        'Couple Story' => 'couple.jpg',
        'Together Forever' => 'family.jpg',
        'Creative Expression' => 'creative.jpg',
    ];

    $imageFile = $packageImages[$package->name] ?? null;
@endphp

<style>
    .detail-header {
        background: linear-gradient(135deg, #fdf5f3, #f8e9e9);
        text-align: center;
        padding: 75px 20px 65px;
    }

    .detail-header span {
        color: #bd8297;
        font-size: 11px;
        letter-spacing: 4px;
        font-weight: 600;
    }

    .detail-header h1 {
        font-family: 'Playfair Display', serif;
        color: #503c3b;
        font-size: clamp(30px, 5vw, 45px);
        margin: 18px 0 12px;
    }

    .detail-header p {
        color: #897b77;
        font-size: 14px;
        line-height: 1.8;
    }

    .detail-section {
        padding: 75px 0 90px;
        background: #fffdfc;
    }

    .detail-card {
        background: white;
        border: 1px solid #f3e8e6;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(80, 50, 50, 0.07);
    }

    .detail-image-wrapper {
        width: 100%;
        height: 480px;
        overflow: hidden;
        background: #f8e9e9;
    }

    .detail-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 25%;
        display: block;
    }

    .detail-placeholder {
        height: 480px;
        background: linear-gradient(135deg, #f8e9e9, #fdf5f3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bd8297;
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        letter-spacing: 3px;
    }

    .detail-content {
        padding: 45px;
    }

    .detail-label {
        color: #bd8297;
        font-size: 10px;
        letter-spacing: 3px;
        font-weight: 700;
    }

    .detail-content h2 {
        font-family: 'Playfair Display', serif;
        color: #503c3b;
        font-size: 35px;
        margin: 15px 0;
    }

    .detail-description {
        color: #897b77;
        line-height: 1.9;
        font-size: 14px;
        margin-bottom: 0;
    }

    .detail-info {
        background: #fdf8f6;
        border: 1px solid #f3e8e6;
        border-radius: 12px;
        padding: 25px;
        margin: 30px 0;
    }

    .info-label {
        color: #897b77;
        font-size: 13px;
    }

    .info-value {
        color: #59443f;
        font-weight: 600;
        font-size: 14px;
    }

    .detail-price {
        color: #bd8297;
        font-size: 25px;
        font-weight: 700;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-book {
        background: #bd8297;
        color: white;
        border: 1px solid #bd8297;
        padding: 14px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1.5px;
        font-weight: 600;
        text-align: center;
        transition: 0.3s ease;
    }

    .btn-book:hover {
        background: #a96880;
        border-color: #a96880;
        color: white;
        transform: translateY(-2px);
    }

    .btn-back {
        border: 1px solid #bd8297;
        color: #bd8297;
        padding: 14px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 11px;
        letter-spacing: 1.5px;
        font-weight: 600;
        text-align: center;
        transition: 0.3s ease;
    }

    .btn-back:hover {
        background: #bd8297;
        color: white;
    }

    @media (max-width: 767px) {
        .detail-header {
            padding: 60px 20px;
        }

        .detail-section {
            padding: 45px 0 65px;
        }

        .detail-image-wrapper,
        .detail-placeholder {
            height: 340px;
        }

        .detail-content {
            padding: 27px 22px;
        }

        .detail-content h2 {
            font-size: 28px;
        }

        .detail-info {
            padding: 20px 15px;
        }

        .detail-price {
            font-size: 20px;
        }

       .detail-actions form {
            margin: 0;
        }

        .detail-actions button {
            cursor: pointer;
        }

        @media (max-width: 767px) {
        .detail-actions form {
            flex: 1 1 100%;
         }

        .detail-actions form button {
            width: 100%;
        }
    }
    }
</style>

<section class="detail-header">
    <span>VADIVA PHOTOGRAPHY STUDIO</span>

    <h1>Discover Your Package</h1>

    <p class="mb-0">
        Setiap foto menyimpan cerita yang layak dikenang.
    </p>
</section>

<section class="detail-section">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="detail-card">

                    <div class="detail-image-wrapper">
                        @if($imageFile)
                            <img
                                src="{{ asset('images/' . $imageFile) }}"
                                class="detail-image"
                                alt="{{ $package->name }}"
                            >
                        @else
                            <div class="detail-placeholder">
                                VADIVA STUDIO
                            </div>
                        @endif
                    </div>

                    <div class="detail-content">

                        <span class="detail-label">
                            KOLEKSI FOTOGRAFI
                        </span>

                        <h2>{{ $package->name }}</h2>

                        <p class="detail-description">
                            {{ $package->description }}
                        </p>

                        <div class="detail-info">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="info-label">
                                    <i class="bi bi-clock me-2"></i>
                                    Durasi Sesi
                                </span>

                                <span class="info-value">
                                    {{ $package->duration_minutes }} Menit
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="info-label">
                                    <i class="bi bi-camera me-2"></i>
                                    Harga Paket
                                </span>

                                <span class="detail-price">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </span>
                            </div>

                        </div>

                        <div class="detail-actions">
                            <a
                            href="{{ route('packages.index') }}"
                            class="btn-back"
    `                       >
                            <i class="bi bi-arrow-left me-2"></i>
                            KEMBALI KE PAKET
                            </a>
                            @auth
                            <form action="{{ route('cart.add', $package->slug) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-book">
                                    <i class="bi bi-bag-plus me-2"></i>
                                    TAMBAH KE KERANJANG
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}" class="btn-book">
                                 LOGIN UNTUK BOOKING
                                 <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        @endauth

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
