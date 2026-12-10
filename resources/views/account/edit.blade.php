@extends('layouts.app')

@section('title', 'Edit Akun | VADIVA Studio')

@section('content')

<style>
    .edit-page {
        background: #faf6f1;
        min-height: 85vh;
        padding: 55px 20px;
        color: #59443c;
    }

    .edit-container {
        max-width: 750px;
        margin: auto;
    }

    .edit-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .edit-heading span {
        color: #a97980;
        font-size: 10px;
        letter-spacing: 4px;
        font-weight: 600;
    }

    .edit-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        margin: 13px 0;
    }

    .edit-card {
        background: #fffdfa;
        border: 1px solid #f0e7df;
        border-radius: 22px;
        padding: 30px;
        margin-bottom: 22px;
        box-shadow: 0 8px 25px rgba(79, 56, 47, .06);
    }

    .edit-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 23px;
    }

    .edit-label {
        display: block;
        font-size: 12px;
        margin-bottom: 8px;
        color: #897c73;
    }

    .edit-input {
        width: 100%;
        border: 1px solid #eadfd8;
        border-radius: 11px;
        padding: 12px 14px;
        margin-bottom: 18px;
        background: #fff;
        color: #59443c;
        font-size: 13px;
        outline: none;
    }

    .edit-input:focus {
        border-color: #a97980;
        box-shadow: 0 0 0 3px rgba(169, 121, 128, .1);
    }

    .edit-button {
        border: none;
        border-radius: 25px;
        padding: 12px 23px;
        background: #a97980;
        color: white;
        font-size: 11px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .edit-button:hover {
        background: #895c65;
        color: white;
    }

    .edit-back {
        background: #f3e7e4;
        color: #895c65;
        margin-left: 7px;
    }

    .edit-error {
        color: #b34c4c;
        font-size: 11px;
        margin-top: -12px;
        margin-bottom: 14px;
    }

    .edit-alert {
        background: #e7f2e8;
        color: #56805d;
        padding: 13px 17px;
        border-radius: 12px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    @media(max-width: 600px) {
        .edit-card {
            padding: 22px;
        }

        .edit-heading h2 {
            font-size: 30px;
        }
    }
</style>

<div class="edit-page">
    <div class="edit-container">

        <div class="edit-heading">
            <span>VADIVA STUDIO</span>
            <h2>Pengaturan Akun</h2>
            <p>Perbarui informasi dan keamanan akun kamu.</p>
        </div>

        @if (session('success'))
            <div class="edit-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="edit-alert" style="background:#f8e3e0;color:#a44f47;">
                Ada data yang perlu diperiksa kembali.
            </div>
        @endif

        <div class="edit-card">

            <h3>Edit Informasi Profil</h3>

            <form action="{{ route('account.update') }}" method="POST">
                @csrf
                @method('PUT')

                <label class="edit-label">Nama Lengkap</label>
                <input type="text" name="name" class="edit-input"
                       value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                <label class="edit-label">Alamat Email</label>
                <input type="email" name="email" class="edit-input"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                <label class="edit-label">Nomor Handphone</label>
                <input type="text" name="phone" class="edit-input"
                       value="{{ old('phone', $user->phone) }}"
                       placeholder="Contoh: 081234567890">
                @error('phone')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                <button type="submit" class="edit-button">
                    SIMPAN PERUBAHAN
                </button>

                <a href="{{ route('account.index') }}"
                   class="edit-button edit-back">
                    KEMBALI
                </a>
            </form>

        </div>

        <div class="edit-card">

            <h3>Ganti Password</h3>

            <form action="{{ route('account.password') }}" method="POST">
                @csrf
                @method('PUT')

                <label class="edit-label">Password Lama</label>
                <input type="password" name="current_password"
                       class="edit-input" required>
                @error('current_password')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                <label class="edit-label">Password Baru</label>
                <input type="password" name="password"
                       class="edit-input" required>
                @error('password')
                    <div class="edit-error">{{ $message }}</div>
                @enderror

                <label class="edit-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="edit-input" required>

                <button type="submit" class="edit-button">
                    GANTI PASSWORD
                </button>
            </form>

        </div>

    </div>
</div>

@endsection
