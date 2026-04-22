@extends('layout.V_template')
@section('title', 'Edit Kategori')

@section('content')
<style>
    /* --- General Layout --- */
    .custom-container {
        max-width: 800px; /* Lebih kecil karena formnya sedikit */
        margin: 0 auto;
        padding-top: 24px;
        padding-bottom: 40px;
    }

    .custom-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
    }

    .back-link {
        color: #9333ea;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: color 0.2s;
    }
    .back-link:hover { color: #7e22ce; text-decoration: underline; }

    /* --- Card Style --- */
    .custom-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        border: 1px solid #f3f4f6;
    }

    /* --- Form Elements --- */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .custom-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        font-size: 14px;
        background-color: #fff;
        transition: all 0.2s ease;
    }

    .custom-input:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }

    /* --- Buttons --- */
    .btn-group {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        justify-content: flex-end; /* Tombol di kanan */
    }

    .btn-save {
        background-color: #9333ea;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.2s;
    }
    .btn-save:hover { background-color: #7e22ce; }

    .btn-cancel {
        background-color: #f3f4f6;
        color: #4b5563;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
    }
    .btn-cancel:hover { background-color: #e5e7eb; color: #374151; }

    /* --- Utilities --- */
    .text-red { color: #ef4444; }
</style>

<main class="h-full overflow-y-auto bg-gray-50">
    <div class="custom-container px-6">

        <div class="custom-header">
            <h2 class="page-title">Edit Kategori</h2>
            <a href="{{ route('kategori.index') }}" class="back-link">&larr; Kembali ke Daftar</a>
        </div>

        @if ($errors->any())
        <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <div style="display: flex; align-items: start;">
                <strong class="text-red" style="margin-right: 8px;">Whoops!</strong>
                <span style="color: #991b1b; font-size: 14px;">Ada masalah dengan input Anda.</span>
            </div>
            <ul style="margin-top: 8px; padding-left: 20px; font-size: 13px; color: #b91c1c;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if ($message = Session::get('success'))
        <div style="background: #f0fdf4; border-left: 4px solid #22c55e; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #15803d; font-size: 14px;">
            {{ $message }}
        </div>
        @endif

        <div class="custom-card">
            <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Kategori <span class="text-red">*</span></label>
                    <input
                        type="text"
                        class="custom-input"
                        name="nama"
                        placeholder="Masukkan nama kategori"
                        value="{{ old('nama', $kategori->nama) }}"
                        required
                        autofocus
                    />
                    <p style="font-size: 12px; color: #6b7280; margin-top: 6px;">
                        Nama kategori akan digunakan untuk mengelompokkan produk.
                    </p>
                </div>

                <div class="btn-group">
                    <a href="{{ route('kategori.index') }}" class="btn-cancel">
                        Batal
                    </a>
                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
@endsection
