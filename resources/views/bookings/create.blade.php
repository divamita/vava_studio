@extends('layouts.app')

@section('title', 'Booking Session | VADIVA Studio')

@section('content')

<style>
    .booking-header {
        background: linear-gradient(135deg, #fdf5f3, #f8e9e9);
        padding: 70px 20px 60px;
        text-align: center;
    }

    .booking-header span {
        color: #bd8297;
        font-size: 11px;
        letter-spacing: 4px;
        font-weight: 600;
    }

    .booking-header h1 {
        font-family: 'Playfair Display', serif;
        color: #503c3b;
        font-size: clamp(30px, 5vw, 43px);
        margin: 17px 0 10px;
    }

    .booking-header p {
        color: #897b77;
        font-size: 14px;
        margin-bottom: 0;
    }

    .booking-section {
        background: #fffdfc;
        padding: 65px 0 85px;
    }

    .booking-card {
        background: #fff;
        border: 1px solid #f3e8e6;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(80, 50, 50, 0.06);
        overflow: hidden;
    }

    .booking-card-body {
        padding: 40px;
    }

    .section-heading {
        font-family: 'Playfair Display', serif;
        color: #503c3b;
        font-size: 23px;
        margin-bottom: 20px;
    }

    .section-subtitle {
        color: #a99a94;
        font-size: 12px;
        margin-top: -12px;
        margin-bottom: 22px;
    }

    .package-summary {
        background: linear-gradient(135deg, #fdf5f3, #f9eeee);
        border: 1px solid #f3e5e5;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 35px;
    }

    .package-summary-label {
        color: #bd8297;
        font-size: 10px;
        letter-spacing: 2.5px;
        font-weight: 700;
    }

    .package-summary h3 {
        font-family: 'Playfair Display', serif;
        color: #503c3b;
        font-size: 23px;
        margin: 12px 0 8px;
    }

    .package-summary p {
        color: #897b77;
        font-size: 13px;
        line-height: 1.8;
    }

    .package-summary-detail {
        border-top: 1px solid #eadbd9;
        padding-top: 17px;
        margin-top: 17px;
    }

    .summary-duration {
        color: #897b77;
        font-size: 12px;
    }

    .summary-price {
        color: #bd8297;
        font-size: 21px;
        font-weight: 700;
    }

    .form-label {
        color: #59443f;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-control,
    .form-select {
        border: 1px solid #eadedb;
        border-radius: 9px;
        padding: 13px 15px;
        font-size: 13px;
        color: #59443f;
        background-color: #fff;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #bd8297;
        box-shadow: 0 0 0 3px rgba(189, 130, 151, 0.12);
    }

    .form-control::placeholder {
        color: #b7aaa5;
    }

    .booking-divider {
        border: 0;
        border-top: 1px solid #f0e7e5;
        margin: 35px 0;
    }

    .booking-submit {
        background: #bd8297;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 15px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        transition: 0.3s ease;
    }

    .booking-submit:hover:not(:disabled) {
        background: #a96880;
        transform: translateY(-2px);
    }

    .booking-submit:disabled {
        background: #c9b4bc;
        cursor: not-allowed;
    }

    .booking-back {
        display: block;
        text-align: center;
        text-decoration: none;
        background: #f9f3f1;
        color: #897b77;
        border-radius: 9px;
        padding: 14px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1px;
        margin-top: 12px;
        transition: 0.3s ease;
    }

    .booking-back:hover {
        background: #f1e5e3;
        color: #59443f;
    }

    .booking-note {
        color: #a99a94;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 17px;
        text-align: center;
    }

    @media (max-width: 767px) {
        .booking-header {
            padding: 55px 20px;
        }

        .booking-section {
            padding: 40px 0 60px;
        }

        .booking-card-body {
            padding: 25px 20px;
        }

        .package-summary {
            padding: 20px;
        }

        .section-heading {
            font-size: 21px;
        }
    }
</style>

<section class="booking-header">
    <span>VADIVA PHOTOGRAPHY STUDIO</span>

    <h1>Book Your Session</h1>

    <p>
        Mari abadikan momen spesialmu bersama VADIVA.
    </p>
</section>

<section class="booking-section">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="booking-card">
                    <div class="booking-card-body">

                        {{-- Selected Package --}}
                        <h3 class="section-heading">
                            Paket Pilihanmu
                        </h3>

                        <p class="section-subtitle">
                            Pastikan paket fotografi yang kamu pilih sudah sesuai.
                        </p>

                        <div class="package-summary">

                            <span class="package-summary-label">
                                PHOTOGRAPHY PACKAGE
                            </span>

                            <h3>{{ $package->name }}</h3>

                            <p class="mb-0">
                                {{ $package->description }}
                            </p>

                            <div class="package-summary-detail">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                    <span class="summary-duration">
                                        <i class="bi bi-clock me-2"></i>
                                        {{ $package->duration_minutes }} Menit
                                    </span>

                                    <span class="summary-price">
                                        Rp {{ number_format($package->price, 0, ',', '.') }}
                                    </span>

                                </div>
                            </div>

                        </div>

                        <form
                            action="{{ route('bookings.store', $package->slug) }}"
                            method="POST"
                        >

                            @csrf

                            {{-- Personal Information --}}
                            <h3 class="section-heading">
                                Informasi Pemesan
                            </h3>

                            <p class="section-subtitle">
                                Isi informasi berikut untuk keperluan pemesanan.
                            </p>

                            <div class="mb-4">
                                <label class="form-label">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="form-control"
                                    value="{{ old('customer_name', auth()->user()->name) }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >

                                @error('customer_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Nomor WhatsApp
                                </label>

                                <input
                                    type="tel"
                                    name="customer_phone"
                                    class="form-control"
                                    value="{{ old('customer_phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    required
                                >

                                @error('customer_phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <hr class="booking-divider">

                            {{-- Schedule --}}
                            <h3 class="section-heading">
                                Pilih Jadwal Sesi
                            </h3>

                            <p class="section-subtitle">
                                Pilih tanggal dan waktu yang tersedia.
                            </p>

                            <div class="mb-4">
                                <label class="form-label">
                                    Jadwal Tersedia
                                </label>

                                <select
                                    name="schedule_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Pilih tanggal dan waktu
                                    </option>

                                    @forelse ($schedules as $schedule)

                                        <option
                                            value="{{ $schedule->id }}"
                                            {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}
                                        >
                                            {{ \Carbon\Carbon::parse($schedule->booking_date)->format('d M Y') }}
                                            |
                                            {{ substr($schedule->start_time, 0, 5) }}
                                            -
                                            {{ substr($schedule->end_time, 0, 5) }}
                                        </option>

                                    @empty

                                        <option value="" disabled>
                                            Belum ada jadwal tersedia
                                        </option>

                                    @endforelse

                                </select>

                                @error('schedule_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <hr class="booking-divider">

                            {{-- Additional Notes --}}
                            <h3 class="section-heading">
                                Catatan Tambahan
                            </h3>

                            <p class="section-subtitle">
                                Sampaikan permintaan khusus jika ada.
                            </p>

                            <div class="mb-4">
                                <textarea
                                    name="notes"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Tuliskan catatan atau permintaan khusus..."
                                >{{ old('notes') }}</textarea>
                            </div>

                            {{-- Submit --}}
                            <button
                                type="submit"
                                class="booking-submit w-100"
                                {{ $schedules->isEmpty() ? 'disabled' : '' }}
                            >
                                <i class="bi bi-calendar-check me-2"></i>
                                KONFIRMASI BOOKING
                            </button>

                            @if($schedules->isEmpty())
                                <p class="text-danger text-center mt-3 mb-0" style="font-size: 12px;">
                                    Saat ini belum ada jadwal yang tersedia.
                                </p>
                            @endif

                            <a
                                href="{{ route('packages.show', $package->slug) }}"
                                class="booking-back"
                            >
                                <i class="bi bi-arrow-left me-2"></i>
                                KEMBALI KE DETAIL PAKET
                            </a>

                            <p class="booking-note">
                                Pastikan seluruh informasi yang kamu masukkan sudah benar
                                sebelum mengonfirmasi pemesanan.
                            </p>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
