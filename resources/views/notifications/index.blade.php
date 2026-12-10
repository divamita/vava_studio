@extends('layouts.app')

@section('title', 'Notifikasi | VADIVA Studio')

@section('content')

<style>
    .notification-page {
        background: #fffdfb;
        min-height: 75vh;
        padding: 65px 20px;
    }

    .notification-container {
        max-width: 850px;
        margin: auto;
    }

    .notification-heading {
        margin-bottom: 35px;
    }

    .notification-heading .eyebrow {
        color: #bd8585;
        letter-spacing: 3px;
        font-size: 12px;
        font-weight: 600;
    }

    .notification-heading h2 {
        color: #654b47;
        margin: 10px 0;
    }

    .notification-heading p {
        color: #968580;
    }

    .notification-card {
        background: #fff;
        border: 1px solid #f0e5e1;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 15px;
        display: flex;
        gap: 18px;
        align-items: flex-start;
        box-shadow: 0 5px 18px rgba(90, 60, 50, 0.04);
    }

    .notification-card.unread {
        background: #fff8f6;
        border-color: #e9c9c3;
    }

    .notification-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        background: #f8e9e6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .notification-content {
        flex: 1;
    }

    .notification-content h5 {
        font-family: 'DM Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #654b47;
        margin-bottom: 7px;
    }

    .notification-content p {
        color: #82736e;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    .notification-date {
        font-size: 12px;
        color: #b09e98;
    }

    .notification-action {
        margin-top: 12px;
    }

    .notification-action button {
        background: #a87570;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 7px 15px;
        font-size: 12px;
        transition: 0.2s;
    }

    .notification-action button:hover {
        background: #895d59;
    }

    .read-label {
        color: #a18b84;
        font-size: 12px;
    }

    .empty-notification {
        text-align: center;
        background: white;
        border: 1px solid #f0e5e1;
        border-radius: 18px;
        padding: 55px 20px;
    }

    .empty-notification .empty-icon {
        font-size: 42px;
        margin-bottom: 15px;
    }

    .empty-notification h5 {
        color: #654b47;
        font-family: 'DM Sans', sans-serif;
        font-weight: 700;
    }

    .empty-notification p {
        color: #968580;
        font-size: 14px;
    }

    @media (max-width: 576px) {
        .notification-page {
            padding: 45px 15px;
        }

        .notification-card {
            padding: 17px;
            gap: 12px;
        }
    }
</style>

<section class="notification-page">
    <div class="notification-container">

        <div class="notification-heading">
            <span class="eyebrow">VADIVA STUDIO</span>
            <h2>Notifikasi</h2>
            <p>Informasi terbaru mengenai booking dan pembayaran kamu.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($notifications as $notification)

            <div class="notification-card {{ !$notification->is_read ? 'unread' : '' }}">

                <div class="notification-icon">
                    🔔
                </div>

                <div class="notification-content">

                    <h5>{{ $notification->title }}</h5>

                    <p>{{ $notification->message }}</p>

                    <span class="notification-date">
                        {{ $notification->created_at->format('d M Y, H:i') }}
                    </span>

                    @if (!$notification->is_read)
                        <div class="notification-action">
                            <form action="{{ route('notifications.read', $notification->id) }}"
                                  method="POST">
                                @csrf

                                <button type="submit">
                                    Tandai Sudah Dibaca
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="read-label mt-2">
                            ✓ Sudah dibaca
                        </div>
                    @endif

                </div>
            </div>

        @empty

            <div class="empty-notification">
                <div class="empty-icon">📭</div>
                <h5>Belum Ada Notifikasi</h5>
                <p>
                    Notifikasi booking dan pembayaran kamu akan muncul di sini.
                </p>
            </div>

        @endforelse

    </div>
</section>

@endsection
