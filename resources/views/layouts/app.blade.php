
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf6f1">

    <title>@yield('title', 'VADIVA Studio')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --pink: #bd8297;
            --pink-dark: #a96880;
            --cream: #fdf8f5;
            --brown: #59443f;
            --text: #554b48;
            --border: #f1e5e6;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #fffdfb;
            color: var(--text);
            overflow-x: hidden;
        }

        img, video, iframe {
            max-width: 100%;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: var(--brown);
        }

        a {
            text-decoration: none;
        }

        button, input, select, textarea {
            font-family: inherit;
        }

        .navbar {
            background: rgba(250, 246, 241, .98);
            min-height: 82px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 5px 24px rgba(76, 53, 43, .06);
            backdrop-filter: blur(12px);
            z-index: 1030;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 600;
            letter-spacing: 2.5px;
            color: var(--brown) !important;
            white-space: nowrap;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            color: var(--pink);
            flex-shrink: 0;
        }

        .brand-text small {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 4px;
            color: #9b817b;
            text-align: center;
            margin-top: 3px;
        }

        .navbar-nav {
            align-items: center;
            gap: 4px;
        }

        .nav-link {
            color: #65534b !important;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .8px;
            margin: 0 6px;
            transition: .3s;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--pink-dark) !important;
        }

        .btn-vadiva,
        .btn-outline-vadiva {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-decoration: none;
            transition: .25s ease;
        }

        .btn-vadiva {
            background: var(--pink);
            color: white;
            border: 1px solid var(--pink);
        }

        .btn-vadiva:hover {
            background: var(--pink-dark);
            border-color: var(--pink-dark);
            color: white;
        }

        .btn-outline-vadiva {
            background: transparent;
            color: var(--pink-dark);
            border: 1px solid #c99ca3;
        }

        .btn-outline-vadiva:hover {
            background: var(--pink);
            border-color: var(--pink);
            color: white;
        }

        .notification-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 12px;
            color: var(--brown);
        }

        .notification-link:hover {
            color: var(--pink-dark);
        }

        .notification-bell {
            width: 22px;
            height: 22px;
        }

        .notification-count {
            position: absolute;
            top: 1px;
            right: 0;
            background: var(--pink-dark);
            color: white;
            font-size: 9px;
            font-weight: 700;
            min-width: 17px;
            height: 17px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 4px;
        }

        .account-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #c99ca3;
            border-radius: 25px;
            padding: 8px 14px;
            background: transparent;
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .7px;
        }

        .account-button:hover,
        .account-button:focus {
            background: #f3e4e5;
            color: var(--pink-dark);
        }

        .account-icon {
            width: 17px;
            height: 17px;
        }

        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 8px;
            box-shadow: 0 10px 30px rgba(76, 53, 43, .10);
            min-width: 205px;
        }

        .dropdown-item {
            padding: 10px 12px;
            color: var(--brown);
            font-size: 12px;
            border-radius: 8px;
        }

        .dropdown-item:hover {
            background: #f8eeee;
            color: var(--pink-dark);
        }

        .dropdown-item-text {
            display: block;
            padding: 8px 12px;
        }

        .dropdown-divider {
            border-color: var(--border);
        }

        .admin-label {
            background: #f7edf1;
            color: #9d6078;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
        }

        .navbar-toggler {
            border: 1px solid #ead5dc;
            border-radius: 10px;
            padding: 7px 10px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(189, 130, 151, .15);
        }

        main {
            min-height: 70vh;
            width: 100%;
        }

        footer {
            background: var(--cream);
            padding: 38px 20px;
            margin-top: 55px;
            text-align: center;
        }

        footer h4 {
            color: var(--pink);
            letter-spacing: 3px;
        }

        footer p {
            font-size: 12px;
            color: #8b7772;
            margin: 6px 0;
        }

        /* TABLET */
        @media (max-width: 991.98px) {
            .navbar {
                min-height: 72px;
            }

            .navbar-collapse {
                padding: 15px 5px 8px;
                max-height: 75vh;
                overflow-y: auto;
            }

            .navbar-nav {
                align-items: stretch;
                gap: 5px;
            }

            .navbar-nav .nav-link {
                margin: 0;
                padding: 10px 8px;
                font-size: 12px;
            }

            .navbar-nav .btn-vadiva,
            .navbar-nav .btn-outline-vadiva {
                margin: 5px 0 !important;
            }

            .notification-link {
                justify-content: flex-start;
                padding: 10px 8px;
                width: fit-content;
            }

            .account-button {
                margin: 5px 0;
            }

            .admin-label {
                display: inline-block;
                margin: 5px 0;
            }

            .dropdown-menu {
                margin-top: 5px;
            }
        }

        /* HANDPHONE */
        @media (max-width: 767.98px) {
            html {
                scroll-padding-top: 75px;
            }

            .navbar {
                padding: 9px 0;
            }

            .navbar .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .navbar-brand {
                font-size: 20px;
                gap: 8px;
                letter-spacing: 2px;
            }

            .brand-icon {
                width: 35px;
                height: 35px;
            }

            .brand-text small {
                font-size: 7px;
                letter-spacing: 3px;
            }

            .navbar-toggler {
                padding: 6px 9px;
            }

            .navbar-collapse {
                padding-top: 14px;
            }

            .navbar-nav .nav-link {
                font-size: 12px;
                padding: 11px 8px;
            }

            .navbar-nav .btn-vadiva,
            .navbar-nav .btn-outline-vadiva {
                width: 100%;
                min-height: 42px;
                font-size: 11px;
            }

            .account-button {
                min-height: 42px;
                font-size: 11px;
            }

            .dropdown-menu {
                width: 100%;
                min-width: 0;
            }

            main {
                min-height: 60vh;
            }

            footer {
                padding: 30px 15px;
                margin-top: 35px;
            }

            footer h4 {
                font-size: 20px;
            }

            footer p {
                font-size: 11px;
            }
        }

        /* HANDPHONE KECIL */
        @media (max-width: 380px) {
            .navbar .container {
                padding-left: 13px;
                padding-right: 13px;
            }

            .navbar-brand {
                font-size: 18px;
            }

            .brand-icon {
                width: 31px;
                height: 31px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand"
           href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : url('/') }}">

            <svg class="brand-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="7" y="19" width="50" height="35" rx="8" stroke="currentColor" stroke-width="2.4"/>
                <path d="M19 19L23 12H40L45 19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                <circle cx="32" cy="36.5" r="11" stroke="currentColor" stroke-width="2.4"/>
                <circle cx="32" cy="36.5" r="5.5" stroke="currentColor" stroke-width="2"/>
                <path d="M49 7.5C49 11 46.5 13.5 43 13.5C46.5 13.5 49 16 49 19.5C49 16 51.5 13.5 55 13.5C51.5 13.5 49 11 49 7.5Z" fill="#C99CA3"/>
            </svg>

            <span class="brand-text">
                VADIVA
                <small>STUDIO</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">

                @if (Auth::check() && Auth::user()->role === 'admin')

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">DASHBOARD</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.bookings') }}">KELOLA BOOKING</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.packages.index') }}">KELOLA PAKET</a>
                    </li>

                    <li class="nav-item d-flex align-items-center">
                        <span class="admin-label">ADMIN</span>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-vadiva ms-lg-2">
                                LOGOUT
                            </button>
                        </form>
                    </li>

                @else

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">HOME</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#studio') }}">STUDIO</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('packages.index') }}">PAKET FOTO</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#about') }}">TENTANG</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#contact') }}">KONTAK</a>
                    </li>

                    @guest

                        <li class="nav-item">
                            <a class="btn btn-outline-vadiva ms-lg-2" href="{{ route('login') }}">
                                LOGIN
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-vadiva ms-lg-2" href="{{ route('register') }}">
                                DAFTAR
                            </a>
                        </li>

                    @else

                        @php
                            $unreadNotifications = Auth::user()
                                ->notificationsData()
                                ->where('is_read', false)
                                ->count();
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                KERANJANG
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('notifications.index') }}"
                               class="notification-link"
                               title="Notifikasi"
                               aria-label="Notifikasi">

                                <svg class="notification-bell" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                                    <path d="M10 21h4"/>
                                </svg>

                                @if ($unreadNotifications > 0)
                                    <span class="notification-count">
                                        {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item dropdown ms-lg-2">
                            <button class="account-button dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                <svg class="account-icon" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
                                </svg>

                                AKUN SAYA
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <span class="dropdown-item-text"
                                          style="font-size:11px;color:#9b817b;">
                                        Hai, {{ Auth::user()->name }}
                                    </span>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('account.index') }}">
                                        <i class="bi bi-person me-2"></i> Profil Saya
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('account.edit') }}">
                                        <i class="bi bi-pencil-square me-2"></i> Edit Profil
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('bookings.history') }}">
                                        <i class="bi bi-calendar-check me-2"></i> Riwayat Booking
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('notifications.index') }}">
                                        <i class="bi bi-bell me-2"></i>
                                        Notifikasi

                                        @if ($unreadNotifications > 0)
                                            <span class="badge rounded-pill ms-1"
                                                  style="background:#a96880;">
                                                {{ $unreadNotifications }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-vadiva ms-lg-2">
                                    LOGOUT
                                </button>
                            </form>
                        </li>

                    @endguest
                @endif

            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <h4>VADIVA STUDIO</h4>
    <p>Capture your moments, keep your memories.</p>
    <p>&copy; {{ date('Y') }} VADIVA Studio. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
