@extends('layouts.app')

@section('title', 'Kelola Paket Foto | VADIVA Studio')

@section('content')

<style>
    .admin-package-page {
        background: #fffdfb;
        min-height: 80vh;
        padding: 55px 0;
    }

    .package-heading {
        margin-bottom: 30px;
    }

    .package-heading h2 {
        font-size: 32px;
        margin-bottom: 8px;
    }

    .package-heading p {
        color: #8b817b;
        margin-bottom: 0;
    }

    .btn-add-package {
        background: #9d6078;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
    }

    .btn-add-package:hover {
        background: #805067;
        color: white;
    }

    .package-table-card {
        background: white;
        border: 1px solid #eee7e2;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(70, 48, 38, 0.04);
    }

    .package-table {
        vertical-align: middle;
        min-width: 750px;
    }

    .package-table thead th {
        color: #88766d;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        border-bottom: 1px solid #eee7e2;
        padding: 16px 12px;
    }

    .package-table tbody td {
        padding: 16px 12px;
        border-color: #f2eeeb;
        font-size: 14px;
    }

    .package-image {
        width: 75px;
        height: 65px;
        object-fit: cover;
        border-radius: 9px;
    }

    .package-name {
        font-weight: 600;
        color: #40332d;
    }

    .package-category {
        color: #91847c;
        font-size: 12px;
        margin-top: 4px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-active {
        background: #e9f4eb;
        color: #477b50;
    }

    .status-inactive {
        background: #f5e9e9;
        color: #a45d5d;
    }

    .btn-edit {
        background: #f7edf1;
        color: #925a70;
        border: none;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 12px;
        text-decoration: none;
    }

    .btn-edit:hover {
        background: #efdce4;
        color: #75445a;
    }

    .btn-delete {
        background: #fff0ef;
        color: #bd625d;
        border: none;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 12px;
    }

    .btn-delete:hover {
        background: #f8ddda;
    }

    .empty-package {
        text-align: center;
        padding: 55px 20px;
        color: #948780;
    }

    .alert {
        border-radius: 10px;
    }
</style>

<div class="admin-package-page">
    <div class="container">

        {{-- Judul halaman --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 package-heading">
            <div>
                <p class="text-uppercase mb-2" style="letter-spacing: 3px; color: #ad8290; font-size: 12px;">
                    VADIVA STUDIO
                </p>

                <h2>Kelola Paket Foto</h2>

                <p>Atur dan perbarui pilihan paket fotografi VADIVA Studio.</p>
            </div>

            <a href="{{ route('admin.packages.create') }}" class="btn-add-package">
                + Tambah Paket
            </a>
        </div>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan gagal --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel paket --}}
        <div class="package-table-card">
            <div class="table-responsive">

                <table class="table package-table mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Booking</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($packages as $package)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if ($package->image)
                                        @if (str_contains($package->image, '/'))
                                            <img
                                                src="{{ asset('storage/' . $package->image) }}"
                                                alt="{{ $package->name }}"
                                                class="package-image"
                                            >
                                        @else
                                            <img
                                                src="{{ asset('images/' . $package->image) }}"
                                                alt="{{ $package->name }}"
                                                class="package-image"
                                            >
                                        @endif
                                    @else
                                        <div class="package-image d-flex align-items-center justify-content-center"
                                             style="background: #f7edf1; color: #a77b8c;">
                                            Tidak ada foto
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="package-name">
                                        {{ $package->name }}
                                    </div>

                                    <div class="package-category">
                                        {{ $package->category->name ?? 'Tanpa kategori' }}
                                    </div>
                                </td>

                                <td>
                                    Rp{{ number_format($package->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $package->duration_minutes }} menit
                                </td>

                                <td>
                                    @if ($package->is_active)
                                        <span class="status-badge status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status-badge status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $package->bookings_count ?? 0 }} kali
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a
                                            href="{{ route('admin.packages.edit', $package->id) }}"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.packages.destroy', $package->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus paket ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-package">
                                        <h5>Belum Ada Paket Foto</h5>
                                        <p>Silakan tambahkan paket foto pertama VADIVA Studio.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>
</div>

@endsection
