<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VADIVA STUDIO | Photography</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #faf6f1;
            color: #493a35;
            overflow-x: hidden;
        }

        a { text-decoration: none; }

        /* NAVBAR */
        nav {
            min-height: 88px;
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            background: rgba(250, 246, 241, .98);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 5px 24px rgba(76, 53, 43, .06);
            backdrop-filter: blur(12px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #59443c;
            white-space: nowrap;
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            color: #ad7885;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }

        .logo-text strong {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 2.5px;
        }

        .logo-text small {
            margin-top: 5px;
            font-size: 8px;
            letter-spacing: 4px;
            color: #a77d78;
            text-align: center;
        }

        .menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
        }

        .menu a {
            color: #65534b;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1.1px;
            transition: .3s;
            white-space: nowrap;
        }

        .menu a:hover {
            color: #b17c83;
        }

        .auth {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            white-space: nowrap;
        }

        .auth > a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 39px;
            padding: 0 17px;
            color: #8f6570;
            border: 1px solid #c99ca3;
            border-radius: 25px;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: .3s;
        }

        .auth > a:hover {
            background: #f3e4e5;
            color: #80545e;
            transform: translateY(-2px);
        }

        .auth .register {
            background: #a97980;
            color: white;
            border-color: #a97980;
        }

        .auth .register:hover {
            background: #8e6068;
            color: white;
        }

        .auth .logout {
            background: transparent;
            color: #8f6570;
            border-color: #c99ca3;
        }

        .auth .admin-label {
            min-height: 27px;
            padding: 0 11px;
            border: none;
            border-radius: 20px;
            background: #f0e3e3;
            color: #966a73;
            font-size: 8px;
            letter-spacing: 1.5px;
        }

        /* IKON NOTIFIKASI */
        .notification-icon {
            position: relative;
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e6cbd1;
            border-radius: 50%;
            color: #956773;
            transition: .3s;
        }

        .notification-icon:hover {
            background: #f3e4e5;
            transform: translateY(-2px);
        }

        .notification-icon svg {
            width: 19px;
            height: 19px;
        }

        .notification-count {
            position: absolute;
            top: -3px;
            right: -4px;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 50%;
            background: #a97980;
            color: white;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* DROPDOWN AKUN */
        .account-menu {
            position: relative;
        }

        .account-button {
            min-height: 40px;
            padding: 0 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #c99ca3;
            border-radius: 25px;
            background: transparent;
            color: #8f6570;
            font-family: 'Poppins', sans-serif;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: .3s;
        }

        .account-button:hover,
        .account-menu.open .account-button {
            background: #f3e4e5;
        }

        .account-button svg {
            width: 17px;
            height: 17px;
        }

        .account-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 205px;
            padding: 9px;
            background: #fffdfa;
            border: 1px solid #f0e1e2;
            border-radius: 15px;
            box-shadow: 0 12px 30px rgba(76, 53, 43, .12);
            z-index: 200;
        }

        .account-menu.open .account-dropdown {
            display: block;
        }

        .account-dropdown a,
        .account-dropdown button {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: #65534b;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            text-align: left;
            cursor: pointer;
        }

        .account-dropdown a:hover,
        .account-dropdown button:hover {
            background: #f8eeee;
            color: #a97980;
        }

        .account-dropdown .dropdown-divider {
            height: 1px;
            margin: 5px 0;
            background: #f0e1e2;
        }

        /* HERO SLIDER */
        .hero {
            min-height: 610px;
            margin: 22px 3%;
            position: relative;
            border-radius: 28px;
            overflow: hidden;
            color: white;
            box-shadow: 0 18px 45px rgba(67, 46, 38, .13);
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            padding: 8%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity .8s ease, visibility .8s ease;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
        }

        .hero-slide::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(39, 29, 25, .68),
                rgba(39, 29, 25, .08)
            );
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
            animation: slideUp .8s ease;
        }

        .hero-content span {
            font-size: 10px;
            letter-spacing: 5px;
            color: #f2dce0;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(43px, 6vw, 69px);
            font-weight: 400;
            line-height: 1.15;
            margin: 25px 0;
        }

        .hero p {
            font-size: 13px;
            line-height: 2;
            max-width: 430px;
            margin-bottom: 35px;
            color: #f4ece8;
        }

        .hero-button {
            display: inline-block;
            padding: 15px 26px;
            background: #f9f1eb;
            color: #59443c;
            border-radius: 30px;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 600;
            transition: .3s;
        }

        .hero-button:hover {
            background: #c99ca3;
            color: white;
            transform: translateY(-4px);
        }

        .hero-arrow {
            position: absolute;
            top: 50%;
            z-index: 5;
            transform: translateY(-50%);
            width: 43px;
            height: 43px;
            border: 1px solid rgba(255,255,255,.6);
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            color: white;
            font-size: 22px;
            cursor: pointer;
            transition: .3s;
        }

        .hero-arrow:hover {
            background: white;
            color: #59443c;
        }

        .hero-prev { left: 22px; }
        .hero-next { right: 22px; }

        .hero-dots {
            position: absolute;
            z-index: 5;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .hero-dot {
            width: 9px;
            height: 9px;
            border: none;
            border-radius: 10px;
            background: rgba(255,255,255,.55);
            cursor: pointer;
            transition: .3s;
        }

        .hero-dot.active {
            width: 27px;
            background: white;
        }

        /* INTRO */
        .intro {
            text-align: center;
            padding: 105px 20px 95px;
        }

        .section-label {
            font-size: 10px;
            letter-spacing: 4px;
            color: #a77d78;
            font-weight: 600;
        }

        .intro h2,
        .packages-heading h2,
        .studio-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 400;
            color: #59443c;
            margin: 20px 0;
        }

        .intro p {
            color: #897c73;
            font-size: 13px;
            line-height: 2.1;
            max-width: 570px;
            margin: auto;
        }

        /* STUDIO */
        .studio {
            padding: 75px 9%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 65px;
            background: #f0e8df;
        }

        .studio-image {
            height: 420px;
            width: 100%;
            object-fit: cover;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(75, 52, 42, .13);
        }

        .studio-content p {
            color: #82736b;
            font-size: 13px;
            line-height: 2.1;
            margin-bottom: 25px;
        }

        .studio-button {
            display: inline-block;
            background: #a97980;
            color: white;
            padding: 13px 22px;
            border-radius: 25px;
            font-size: 11px;
            transition: .3s;
        }

        .studio-button:hover {
            background: #895c65;
            color: white;
            transform: translateY(-3px);
        }

        /* PACKAGES */
        .packages {
            padding: 95px 8%;
            text-align: center;
        }

        .packages-heading p {
            color: #897c73;
            font-size: 13px;
            margin-bottom: 45px;
        }

        .package-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 27px;
        }

        .package-card {
            background: #fffdfa;
            text-align: left;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 9px 28px rgba(79, 56, 47, .07);
            transition: .35s ease;
        }

        .package-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 18px 35px rgba(79, 56, 47, .13);
        }

        .package-image {
            height: 255px;
            overflow: hidden;
        }

        .package-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .5s;
        }

        .package-card:hover .package-image img {
            transform: scale(1.05);
        }

        .package-info { padding: 24px; }

        .package-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 500;
            color: #59443c;
            margin-bottom: 12px;
        }

        .package-info p {
            font-size: 12px;
            line-height: 1.9;
            color: #897c73;
            min-height: 68px;
        }

        .package-button {
            display: inline-block;
            margin-top: 17px;
            padding: 11px 19px;
            background: #a97980;
            color: white;
            border-radius: 25px;
            font-size: 10px;
            letter-spacing: 1px;
            transition: .3s;
        }

        .package-button:hover {
            background: #895c65;
            color: white;
            transform: translateY(-3px);
        }

        /* EXPLORE CARD */
        .explore-card {
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            background:
                linear-gradient(rgba(76, 52, 48, .68), rgba(76, 52, 48, .68)),
                url('https://images.unsplash.com/photo-1518837695005-2083093ee35b?auto=format&fit=crop&w=900&q=80') center/cover;
            text-align: center;
            color: white;
        }

        .explore-content span {
            font-size: 10px;
            letter-spacing: 3px;
            color: #f1dce0;
        }

        .explore-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 400;
            color: white;
            margin: 18px 0;
        }

        .explore-content p {
            color: #f5e9e4;
            font-size: 12px;
            line-height: 1.9;
        }

        .explore-content .package-button {
            background: #f9f1eb;
            color: #59443c;
        }

        /* CTA */
        .cta {
            margin: 15px 5% 85px;
            padding: 65px 25px;
            text-align: center;
            background:
                linear-gradient(rgba(66, 48, 43, .62), rgba(66, 48, 43, .62)),
                url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1400&q=80') center/cover;
            border-radius: 27px;
            color: white;
        }

        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 400;
            margin-bottom: 15px;
        }

        .cta p {
            font-size: 12px;
            color: #f0e6e1;
            margin-bottom: 25px;
        }

        /* FOOTER */
        footer {
            padding: 35px 20px;
            text-align: center;
            background: #493a35;
            color: #eee5dc;
            font-size: 10px;
            letter-spacing: 1.5px;
        }

        footer p {
            margin-top: 8px;
            color: #cbbab0;
            font-size: 10px;
            letter-spacing: .5px;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            nav {
                padding-left: 4%;
                padding-right: 4%;
                gap: 15px;
            }

            .menu { gap: 15px; }
            .menu a { font-size: 9px; }
            .logo-text strong { font-size: 19px; }
        }

        @media(max-width: 900px) {
            nav {
                padding: 18px 5%;
                flex-wrap: wrap;
            }

            .menu {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 18px;
            }

            .studio {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .studio-image { height: 330px; }

            .package-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            nav { justify-content: center; }

            .logo { margin-right: auto; }

            .logo-icon {
                width: 36px;
                height: 36px;
            }

            .logo-text strong { font-size: 18px; }

            .menu { gap: 13px; }
            .menu a { font-size: 9px; }

            .auth {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .hero {
                min-height: 510px;
                margin: 12px;
            }

            .hero-slide {
                padding: 8%;
                background-position: 60% center;
            }

            .hero h1 { font-size: 43px; }

            .hero-arrow {
                width: 35px;
                height: 35px;
            }

            .hero-prev { left: 10px; }
            .hero-next { right: 10px; }

            .intro { padding: 75px 22px; }
            .studio { padding: 55px 7%; }

            .package-container { grid-template-columns: 1fr; }
            .packages { padding: 70px 7%; }
            .explore-card { min-height: 330px; }
            .cta h2 { font-size: 29px; }

            .account-dropdown {
                right: 0;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : url('/') }}"
           class="logo" aria-label="VADIVA Studio">

            <svg class="logo-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="7" y="19" width="50" height="35" rx="8" stroke="currentColor" stroke-width="2.4"/>
                <path d="M19 19L23 12H40L45 19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="32" cy="36.5" r="11" stroke="currentColor" stroke-width="2.4"/>
                <circle cx="32" cy="36.5" r="5.5" stroke="currentColor" stroke-width="2"/>
                <path d="M47 25H49" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                <path d="M49 7.5C49 11 46.5 13.5 43 13.5C46.5 13.5 49 16 49 19.5C49 16 51.5 13.5 55 13.5C51.5 13.5 49 11 49 7.5Z" fill="#C99CA3"/>
                <path d="M55 20C55 22.2 53.4 23.8 51.2 23.8C53.4 23.8 55 25.4 55 27.6C55 25.4 56.6 23.8 58.8 23.8C56.6 23.8 55 22.2 55 20Z" fill="#C99CA3"/>
            </svg>

            <span class="logo-text">
                <strong>VADIVA</strong>
                <small>STUDIO</small>
            </span>
        </a>

        @auth
            @if (Auth::user()->role === 'admin')

                <div class="menu">
                    <a href="{{ route('admin.dashboard') }}">DASHBOARD</a>
                    <a href="{{ route('admin.bookings') }}">KELOLA BOOKING</a>
                    <a href="{{ route('admin.packages.index') }}">KELOLA PAKET</a>
                </div>

                <div class="auth">
                    <span class="admin-label">ADMIN</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout"
                                style="min-height:39px;padding:0 17px;border-radius:25px;font-family:inherit;font-size:9px;letter-spacing:1px;cursor:pointer;">
                            LOGOUT
                        </button>
                    </form>
                </div>

            @else

                <div class="menu">
                    <a href="{{ url('/') }}">HOME</a>
                    <a href="{{ url('/#studio') }}">STUDIO</a>
                    <a href="{{ url('/#packages') }}">PAKET FOTO</a>
                    <a href="{{ url('/#about') }}">TENTANG</a>
                    <a href="{{ url('/#contact') }}">KONTAK</a>
                </div>

                @php
                    $unreadNotifications = Auth::user()
                        ->notificationsData()
                        ->where('is_read', false)
                        ->count();
                @endphp

                <div class="auth">

                    <a href="{{ route('notifications.index') }}"
                       class="notification-icon"
                       aria-label="Notifikasi"
                       title="Notifikasi">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        @if ($unreadNotifications > 0)
                            <span class="notification-count">
                                {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                            </span>
                        @endif
                    </a>

                    <div class="account-menu" id="accountMenu">
                        <button type="button" class="account-button" id="accountButton">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            </svg>
                            AKUN SAYA
                            <span>⌄</span>
                        </button>

                    <div class="account-dropdown">

                        <a href="{{ route('account.index') }}">
                            Profil Saya
                        </a>

                        <a href="{{ route('account.edit') }}">
                            Edit Profil
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('bookings.history') }}">
                            Riwayat Booking
                        </a>

                        <div class="dropdown-divider"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>

                    </div>
                    </div>

                </div>

            @endif

        @else

            <div class="menu">
                <a href="{{ url('/') }}">HOME</a>
                <a href="#studio">STUDIO</a>
                <a href="#packages">PAKET FOTO</a>
                <a href="#about">TENTANG</a>
                <a href="#contact">KONTAK</a>
            </div>

            <div class="auth">
                <a href="{{ route('login') }}">LOGIN</a>
                <a href="{{ route('register') }}" class="register">DAFTAR</a>
            </div>

        @endauth
    </nav>

    <!-- HERO PHOTO SLIDER -->
    <section class="hero">

        <div class="hero-slide active"
             style="background-image:url('https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=1800&q=85')">

            <div class="hero-content">
                <span>WELCOME TO VADIVA STUDIO</span>
                <h1>Capture Your<br>Precious Moments.</h1>
                <p>
                    Every picture tells a story. Let us help you capture
                    your beautiful moments through timeless photography.
                </p>
                <a href="{{ route('packages.index') }}" class="hero-button">
                    EXPLORE OUR PACKAGES
                </a>
            </div>
        </div>

        <div class="hero-slide"
             style="background-image:url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1800&q=85')">

            <div class="hero-content">
                <span>YOUR STORY, OUR LENS</span>
                <h1>Beautiful Stories<br>Begin Here.</h1>
                <p>
                    Discover a comfortable photography experience
                    and create memories that last forever.
                </p>
                <a href="{{ route('packages.index') }}" class="hero-button">
                    DISCOVER VADIVA
                </a>
            </div>
        </div>

        <div class="hero-slide"
             style="background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1800&q=85')">

            <div class="hero-content">
                <span>MAKE IT MEMORABLE</span>
                <h1>Moments Worth<br>Keeping Forever.</h1>
                <p>
                    From personal portraits to special celebrations,
                    let every moment become a beautiful memory.
                </p>
                <a href="{{ route('packages.index') }}" class="hero-button">
                    BOOK YOUR SESSION
                </a>
            </div>
        </div>

        <button class="hero-arrow hero-prev" type="button"
                aria-label="Previous photo" onclick="changeSlide(-1)">
            ‹
        </button>

        <button class="hero-arrow hero-next" type="button"
                aria-label="Next photo" onclick="changeSlide(1)">
            ›
        </button>

        <div class="hero-dots">
            <button class="hero-dot active" type="button"
                    onclick="showSlide(0)" aria-label="Photo 1"></button>
            <button class="hero-dot" type="button"
                    onclick="showSlide(1)" aria-label="Photo 2"></button>
            <button class="hero-dot" type="button"
                    onclick="showSlide(2)" aria-label="Photo 3"></button>
        </div>

    </section>

    <!-- ABOUT -->
    <section class="intro" id="about">
        <span class="section-label">ABOUT VADIVA</span>
        <h2>Every Moment Deserves to Be Remembered</h2>
        <p>
            VADIVA STUDIO hadir sebagai ruang untuk mengabadikan
            setiap cerita, ekspresi, dan momen berharga melalui
            pengalaman fotografi yang nyaman dan berkesan.
        </p>
    </section>

    <!-- STUDIO -->
    <section class="studio" id="studio">

        <img class="studio-image"
             src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1000&q=85"
             alt="Photography studio">

        <div class="studio-content">
            <span class="section-label">OUR STUDIO</span>
            <h2>A Space to Create Beautiful Memories</h2>
            <p>
                Dari sesi foto personal hingga momen bersama orang tersayang,
                VADIVA menyediakan pengalaman fotografi yang dirancang agar
                setiap cerita memiliki hasil yang istimewa.
            </p>
            <a href="{{ route('packages.index') }}" class="studio-button">
                DISCOVER MORE
            </a>
        </div>

    </section>

    <!-- PACKAGES -->
    <section class="packages" id="packages">

        <div class="packages-heading">
            <span class="section-label">OUR PHOTOGRAPHY SERVICES</span>
            <h2>Find Your Perfect Moment</h2>
            <p>
                Discover the perfect photography experience for every special occasion.
            </p>
        </div>

        <div class="package-container">

            <div class="package-card">
                <div class="package-image">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=85"
                         alt="Personal Portrait">
                </div>
                <div class="package-info">
                    <h3>Personal Portrait</h3>
                    <p>
                        Abadikan pesona dirimu melalui sesi foto personal,
                        self portrait, dan personal branding.
                    </p>
                    <a href="{{ route('packages.index') }}" class="package-button">BOOK NOW</a>
                </div>
            </div>

            <div class="package-card">
                <div class="package-image">
                    <img src="https://images.unsplash.com/photo-1633061273916-9f3edf723066?auto=format&fit=crop&w=800&q=85"
                         alt="Graduation Photography">
                </div>
                <div class="package-info">
                    <h3>Graduation</h3>
                    <p>
                        Rayakan pencapaian istimewamu dengan foto wisuda
                        yang berkesan dan penuh cerita.
                    </p>
                    <a href="{{ route('packages.index') }}" class="package-button">BOOK NOW</a>
                </div>
            </div>

            <div class="package-card">
                <div class="package-image">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=85"
                         alt="Couple Photography">
                </div>
                <div class="package-info">
                    <h3>Couple & Prewedding</h3>
                    <p>
                        Abadikan kisah cinta dan momen kebersamaan
                        melalui foto pasangan yang romantis.
                    </p>
                    <a href="{{ route('packages.index') }}" class="package-button">BOOK NOW</a>
                </div>
            </div>

            <div class="package-card">
                <div class="package-image">
                    <img src="https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=800&q=85"
                         alt="Family Photography">
                </div>
                <div class="package-info">
                    <h3>Family & Group</h3>
                    <p>
                        Simpan kenangan bersama keluarga dan sahabat
                        dalam potret yang hangat.
                    </p>
                    <a href="{{ route('packages.index') }}" class="package-button">BOOK NOW</a>
                </div>
            </div>

            <div class="package-card">
                <div class="package-image">
                    <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=800&q=85"
                         alt="Creative Editorial">
                </div>
                <div class="package-info">
                    <h3>Creative & Editorial</h3>
                    <p>
                        Wujudkan konsep foto unik untuk fashion,
                        editorial, dan kebutuhan konten kreatif.
                    </p>
                    <a href="{{ route('packages.index') }}" class="package-button">BOOK NOW</a>
                </div>
            </div>

            <div class="package-card explore-card">
                <div class="explore-content">
                    <span>VADIVA EXPERIENCE</span>
                    <h3>Find More Beautiful Moments</h3>
                    <p>
                        Temukan pilihan paket fotografi lainnya dan pilih
                        pengalaman yang paling sesuai dengan ceritamu.
                    </p>
                    <a href="{{ route('packages.index') }}" class="package-button">
                        VIEW ALL PACKAGES
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="cta">
        <h2>Let's Make Your Moments Timeless</h2>
        <p>Your beautiful story deserves to be captured.</p>
        <a href="{{ route('packages.index') }}" class="hero-button">
            START YOUR BOOKING
        </a>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        © 2026 VADIVA STUDIO. ALL RIGHTS RESERVED.
        <p>Capture moments, create memories.</p>
    </footer>

    <!-- JAVASCRIPT: SLIDER DAN MENU AKUN -->
    <script>
        let currentSlide = 0;
        let slideTimer;

        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');

        function showSlide(index) {
            if (!slides.length) return;

            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            currentSlide = (index + slides.length) % slides.length;

            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');

            resetSlideTimer();
        }

        function changeSlide(direction) {
            showSlide(currentSlide + direction);
        }

        function resetSlideTimer() {
            clearInterval(slideTimer);

            slideTimer = setInterval(function () {
                showSlide(currentSlide + 1);
            }, 5000);
        }

        if (slides.length) {
            resetSlideTimer();
        }

        // Dropdown Akun Saya
        const accountMenu = document.getElementById('accountMenu');
        const accountButton = document.getElementById('accountButton');

        if (accountMenu && accountButton) {
            accountButton.addEventListener('click', function () {
                accountMenu.classList.toggle('open');
            });

            document.addEventListener('click', function (event) {
                if (!accountMenu.contains(event.target)) {
                    accountMenu.classList.remove('open');
                }
            });
        }
    </script>

</body>
</html>