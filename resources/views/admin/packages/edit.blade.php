@extends('layouts.app')

@section('title', 'Edit Paket Foto | VADIVA Studio')

@section('content')

<style>
    .admin-form-page {
        background: #fffdfb;
        min-height: 80vh;
        padding: 55px 0;
    }

    .form-heading {
        margin-bottom: 30px;
    }

    .form-heading h2 {
        font-size: 32px;
        margin-bottom: 8px;
    }

    .form-heading p {
        color: #8b817b;
    }

    .package-form-card {
        background: white;
        border: 1px solid #eee7e2;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(70, 48, 38, 0.04);
        max-width: 850px;
    }

    .form-label {
        color: #55463e;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #e8ded8;
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #b9879a;
        box-shadow: 0 0 0 3px rgba(185, 135, 154, 0.12);
    }

    .form-text {
        color: #9a8d86;
        font-size: 12px;
    }

    .current-image {
        width: 180px;
        height: 130px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #eee7e2;
        margin-bottom: 12px;
    }

    .btn-save {
        background: #9d6078;
        color: white;
        border: none;
        padding: 11px 23px;
        border-radius: 9px;
    }

    .btn-save:hover {
        background: #805067;
        color: white;
    }

    .btn-back {
        background: #f5efeb;
        color: #66564d;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-back:hover {
        background: #eee4de;
        color: #493b34;
    }
</style>

<div class="admin-form-page">
    <div class="container">

        <div class="form-heading">
            <p class="text-uppercase mb-2" style="letter-spacing: 3px; color: #ad8290; font-size: 12px;">
                VADIVA STUDIO
            </p>

            <h2>Edit Paket Foto</h2>

            <p>Perbarui informasi paket fotografi VADIVA Studio.</p>
        </div>

        <div class="package-form-card">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang kamu masukkan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.packages.update', $package->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                {{-- Nama paket --}}
                <div class="mb-4">
                    <label for="name" class="form-label">Nama Paket</label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', $package->name) }}"
                        required
                    >
                </div>

                {{-- Kategori --}}
                <div class="mb-4">
                    <label for="category_id" class="form-label">Kategori Paket</label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="form-select"
                        required
                    >
                        <option value="">Pilih kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $package->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label for="description" class="form-label">Deskripsi Paket</label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        rows="4"
                        placeholder="Jelaskan layanan dan keunggulan paket ini..."
                    >{{ old('description', $package->description) }}</textarea>
                </div>

                <div class="row">

                    {{-- Harga --}}
                    <div class="col-md-6 mb-4">
                        <label for="price" class="form-label">Harga Paket (Rp)</label>

                        <input
                            type="number"
                            name="price"
                            id="price"
                            class="form-control"
                            value="{{ old('price', $package->price) }}"
                            min="0"
                            step="1000"
                            required
                        >
                    </div>

                    {{-- Durasi --}}
                    <div class="col-md-6 mb-4">
                        <label for="duration_minutes" class="form-label">Durasi (Menit)</label>

                        <input
                            type="number"
                            name="duration_minutes"
                            id="duration_minutes"
                            class="form-control"
                            value="{{ old('duration_minutes', $package->duration_minutes) }}"
                            min="1"
                            required
                        >
                    </div>

                </div>

                {{-- Foto saat ini --}}
                <div class="mb-4">
                    <label class="form-label d-block">Foto Paket Saat Ini</label>

                    @if ($package->image)
                        @if (str_contains($package->image, '/'))
                            <img
                                src="{{ asset('storage/' . $package->image) }}"
                                alt="{{ $package->name }}"
                                class="current-image"
                            >
                        @else
                            <img
                                src="{{ asset('images/' . $package->image) }}"
                                alt="{{ $package->name }}"
                                class="current-image"
                            >
                        @endif
                    @else
                        <p class="text-muted">Belum ada foto paket.</p>
                    @endif
                </div>

                {{-- Ganti foto --}}
                <div class="mb-4">
                    <label for="image" class="form-label">Ganti Foto Paket</label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <div class="form-text">
                        Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="is_active" class="form-label">Status Paket</label>

                    <select
                        name="is_active"
                        id="is_active"
                        class="form-select"
                        required
                    >
                        <option
                            value="1"
                            {{ old('is_active', (int) $package->is_active) == 1 ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="0"
                            {{ old('is_active', (int) $package->is_active) == 0 ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a
                        href="{{ route('admin.packages.index') }}"
                        class="btn-back"
                    >
                        Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
