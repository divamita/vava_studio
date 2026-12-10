@extends('layouts.app')

@section('title', 'Akun Saya | VADIVA Studio')

@section('content')

<style>
    .account-page {
        background: #faf6f1;
        min-height: 85vh;
        padding: 65px 20px;
        color: #59443c;
    }

    .account-container {
        max-width: 950px;
        margin: auto;
    }

    .account-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .account-heading span {
        color: #a97980;
        font-size: 10px;
        letter-spacing: 4px;
        font-weight: 600;
    }

    .account-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        margin: 13px 0;
    }

    .account-heading p {
        color: #897c73;
        font-size: 13px;
    }

    .account-card {
        background: #fffdfa;
        border: 1px solid #f0e7df;
        border-radius: 22px;
        padding: 35px;
        box-shadow: 0 8px 25px rgba(79, 56, 47, .07);
    }

    .account-profile {
        text-align: center;
        padding-bottom: 28px;
        border-bottom: 1px solid #eee4dc;
        margin-bottom: 28px;
    }

    .account-avatar {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: #f3e1e4;
        color: #a97980;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        margin: 0 auto 15px;
    }

    .account-profile h3 {
        font-family: 'Playfair Display', serif;
        margin-bottom: 5px;
    }

    .account-profile p {
        color: #a18e83;
        font-size: 12px;
    }

    .account-information {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .info-label {
        color: #a18e83;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .info-value {
        color: #59443c;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .account-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 35px;
        padding-top: 25px;
        border-top: 1px solid #eee4dc;
    }

    .account-button {
        display: inline-block;
        text-decoration: none;
        border: none;
        border-radius: 25px;
        padding: 12px 22px;
        background: #a97980;
        color: white;
        font-size: 11px;
        transition: .3s;
    }

    .account-button:hover {
        background: #895c65;
        color: white;
        transform: translateY(-2px);
    }

    .account-button.secondary {
        background: #f3e7e4;
        color: #895c65;
    }

    .account-button.secondary:hover {
        background: #ead6d4;
    }

    .account-alert {
        background: #e7f2e8;
        color: #56805d;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    @media(max-width: 600px) {
        .account-heading h2 {
            font-size: 30px;
        }

        .account-card {
            padding: 23px;
        }

        .account-information {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }
</style>

<div class="account-page">
    <div class="account-container">

        <div class="account-heading">
            <span>VADIVA STUDIO</span>
            <h2>Akun Saya</h2>
            <p>Kelola informasi pribadi dan akun kamu di VADIVA Studio.</p>
        </div>

        @if (session('success'))
            <div class="account-alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="account-card">

            <div class="account-profile">
                <div class="account-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <h3>{{ $user->name }}</h3>
                <p>Member VADIVA Studio</p>
            </div>

            <div class="account-information">

                <div>
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">{{ $user->name }}</div>
                </div>

                <div>
                    <div class="info-label">Alamat Email</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <div>
                    <div class="info-label">Nomor Handphone</div>
                    <div class="info-value">
                        {{ $user->phone ?: 'Belum ditambahkan' }}
                    </div>
                </div>

                <div>
                    <div class="info-label">Jenis Akun</div>
                    <div class="info-value">Customer</div>
                </div>

            </div>

            <div class="account-actions">

                <a href="{{ route('account.edit') }}" class="account-button">
                    EDIT PROFIL
                </a>

                <a href="{{ route('bookings.history') }}"
                   class="account-button secondary">
                    RIWAYAT BOOKING
                </a>

                <a href="{{ route('packages.index') }}"
                   class="account-button secondary">
                    LIHAT PAKET FOTO
                </a>

            </div>

        </div>

    </div>
</div>

@endsection
