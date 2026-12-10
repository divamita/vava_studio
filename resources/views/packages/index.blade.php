@extends('layouts.app')

@section('title', 'Paket Foto | VADIVA Studio')

@section('content')

<style>
    .package-header {
        background: linear-gradient(135deg, #fdf5f3, #f8e9e9);
        padding: 85px 20px 75px;
        text-align: center;
    }

    .package-header .subtitle {
        color: #bd8297;
        letter-spacing: 4px;
        font-size: 11px;
        font-weight: 600;
    }

    .package-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 5vw, 48px);
        color: #503c3b;
        margin: 18px 0;
    }

    .package-header p {
        color: #897b77;
        max-width: 540px;
        margin: auto;
        line-height: 1.9;
        font-size: 14px;
    }

    .package-section {
        padding: 75px 0 90px;
        background: #fffdfc;
    }

    .package-card {
        border: 1px solid #f3e8e6;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        height: 100%;
        box-shadow: 0 8px 30px rgba(80, 50, 50, 0.06);
        transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .package-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 40px rgba(80, 50, 50, 0.13);
    }

    /* FOTO PAKET */
    .package-image-wrapper {
        width: 100%;
        height: 350px;
        overflow: hidden;
        position: relative;
        background: #f7eae8;
    }

    .package-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 25%;
        display: block;
        transition: transform 0.6s ease;
    }

    .package-card:hover .package-image {
        transform: scale(1.03);
    }

    .package-image-wrapper::after {
        content: "";
        position: absolute;
        inset: 65% 0 0;
        background: linear-gradient(
            to bottom,
            transparent,
            rgba(45, 30, 30, 0.12)
        );
        pointer-events: none;
    }

    .package-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #f8e9e9, #fdf5f3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bd8297;
        letter-spacing: 4px;
        font-family: 'Playfair Display', serif;
        font-size: 21px;
    }

    /* INFORMASI PAKET */
    .package-info {
        padding: 27px 25px 25px;
    }

    .package-label {
        color: #bd8297;
        font-size: 10px;
        letter-spacing: 2.5px;
        font-weight: 700;
    }

    .package-name {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        color: #503c3b;
        margin: 13px 0;
        line-height: 1.4;
    }

    .package-description {
        color: #897b77;
        font-size: 13px;
        line-height: 1.9;
        min-height: 74px;
        margin-bottom: 17px;
    }

    .package-divider {
        border: 0;
        border-top: 1px solid #f1e6e3;
        margin: 18px 0;
    }

    .package-duration {
        color: #897b77;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .package-price-label {
        color: #a99a94;
        font-size: 10px;
        letter-spacing: 1.5px;
        margin-bottom: 4px;
    }

    .package-price {
        color: #bd8297;
        font-size: 23px;
        font-weight: 700;
    }

    .package-button {
        display: block;
        background: #bd8297;
        color: white;
        text-decoration: none;
        text-align: center;
        padding: 13px;
        margin-top: 22px;
        border-radius: 8px;
        font-size: 11px;
        letter-spacing: 1.5px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .package-button:hover {
        background: #a96880;
        color: white;
        transform: translateY(-2px);
    }

    .package-empty {
        padding: 65px 20px;
        background: #fff;
        border-radius: 18px;
        border: 1px solid #f3e8e6;
    }

    .package-empty h4 {
        font-family: 'Playfair Display', serif;
        color: #503c3b;
    }

    /* TAMPILAN HP */
    @media (max-width: 767px) {
        .package-header {
            padding: 65px 20px;
        }

        .package-section {
            padding: 45px 0 65px;
        }

        .package-image-wrapper {
            height: 320px;
        }

        .package-info {
            padding: 23px;
        }
    }
</style>

<section class="package-header">
    <span class="subtitle">VADIVA PHOTOGRAPHY STUDIO</span>

    <h1>Paket Fotografi Kami</h1>

    <p>
        Setiap momen memiliki cerita yang berharga.
        Temukan paket fotografi yang tepat untuk mengabadikan
        setiap cerita istimewamu bersama VADIVA.
    </p>
</section>

<section class="package-section">
    <div class="container">
        <div class="row g-4">

            @forelse ($packages as $package)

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

                <div class="col-md-6 col-lg-4">
                    <div class="package-card">

                        <div class="package-image-wrapper">
                            @if($imageFile)
                                <img
                                    src="{{ asset('images/' . $imageFile) }}"
                                    class="package-image"
                                    alt="{{ $package->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="package-placeholder">
                                    VADIVA STUDIO
                                </div>
                            @endif
                        </div>

                        <div class="package-info">

                            <span class="package-label">
                                KOLEKSI FOTOGRAFI
                            </span>

                            <h3 class="package-name">
                                {{ $package->name }}
                            </h3>

                            <p class="package-description">
                                {{ $package->description }}
                            </p>

                            <hr class="package-divider">

                            <p class="package-duration">
                                <i class="bi bi-clock me-2"></i>
                                Durasi sesi:
                                {{ $package->duration_minutes }} menit
                            </p>

                            <p class="package-price-label">
                                MULAI DARI
                            </p>

                            <div class="package-price">
                                Rp {{ number_format($package->price, 0, ',', '.') }}
                            </div>

                            <a
                                href="{{ route('packages.show', $package->slug) }}"
                                class="package-button"
                            >
                                LIHAT DETAIL PAKET
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="package-empty text-center">
                        <h4>Belum Ada Paket Fotografi</h4>
                        <p class="text-muted mb-0">
                            Saat ini belum ada paket fotografi yang tersedia.
                            Silakan kunjungi kembali nanti.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</section>

@endsection
