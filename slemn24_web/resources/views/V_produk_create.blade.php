@extends('layout.V_template')
@section('title', 'Tambah Produk Baru')

@section('content')
<style>
    /* --- Layout & General --- */
    .custom-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    .custom-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        margin-top: 24px;
    }

    /* Grid Layout */
    .custom-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 1024px) {
        .custom-grid {
            grid-template-columns: 2fr 1fr; /* Kiri: 66%, Kanan: 33% */
        }
    }

    /* Card Style */
    .custom-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #f3f4f6;
        margin-bottom: 24px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e7eb;
    }

    /* --- Form Elements --- */
    .form-group { margin-bottom: 16px; }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .custom-input, .custom-select, .custom-textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        font-size: 14px;
        background-color: #fff;
        transition: all 0.2s;
    }

    .custom-input:focus, .custom-select:focus, .custom-textarea:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.1);
    }

    /* --- Varian Section --- */
    .varian-item {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        position: relative;
    }

    .varian-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 12px;
    }

    .btn-add-varian {
        background-color: #9333ea;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        transition: background 0.2s;
    }
    .btn-add-varian:hover { background-color: #7e22ce; }

    .btn-remove {
        color: #ef4444;
        cursor: pointer;
        font-size: 12px;
        position: absolute;
        top: 12px;
        right: 12px;
        font-weight: 600;
    }

    /* --- Upload Area (YANG DIPERBAIKI) --- */
    .upload-area {
        display: flex;              /* Flexbox agar konten di tengah */
        flex-direction: column;     /* Susun vertikal */
        align-items: center;        /* Tengah secara horizontal */
        justify-content: center;    /* Tengah secara vertikal */
        min-height: 200px;          /* Tinggi minimum agar tidak gepeng */
        border: 2px dashed #d8b4fe;
        background-color: #faf5ff;
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }
    .upload-area:hover {
        background-color: #f3e8ff;
        border-color: #9333ea;
    }

    /* --- Buttons --- */
    .btn-save {
        width: 100%;
        background-color: #9333ea;
        color: white;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-save:hover { background-color: #7e22ce; }

    .btn-cancel {
        width: 100%;
        display: block;
        text-align: center;
        background-color: #f3f4f6;
        color: #374151;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        margin-top: 10px;
    }
    .btn-cancel:hover { background-color: #e5e7eb; }

    /* Utility */
    .text-red { color: #ef4444; }
    .hidden { display: none; }
</style>

<main class="h-full overflow-y-auto bg-gray-50">
    <div class="custom-container px-6">

        <div class="custom-header">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h2>
            <a href="{{ route('produk.index') }}" class="text-purple-600 hover:underline text-sm font-medium">&larr; Kembali</a>
        </div>

        @if ($errors->any())
        <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <strong class="text-red">Periksa inputan Anda:</strong>
            <ul style="margin-top: 5px; padding-left: 20px; font-size: 14px; color: #991b1b;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" id="form-produk">
            @csrf

            <div class="custom-grid">

                <div>
                    <div class="custom-card">
                        <h3 class="card-title">Informasi Dasar</h3>

                        <div class="form-group">
                            <label class="form-label">Nama Produk <span class="text-red">*</span></label>
                            <input type="text" name="nama" class="custom-input" value="{{ old('nama') }}" placeholder="Contoh: Kaos Polos Cotton Combed" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id" class="custom-select">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach(\App\Models\M_KategoriProduk::all() as $kategori)
                                        <option value="{{ $kategori->id_kategori }}" {{ old('kategori_id') == $kategori->id_kategori ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tipe Produk <span class="text-red">*</span></label>
                                <select name="tipe_produk" id="tipe_produk" class="custom-select" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="biasa" {{ old('tipe_produk') == 'biasa' ? 'selected' : '' }}>📦 Produk Stok (Ready)</option>
                                    <option value="custom" {{ old('tipe_produk') == 'custom' ? 'selected' : '' }}>✨ Produk Custom</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="custom-textarea" placeholder="Jelaskan detail produk...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>

                    <div class="custom-card">
                        <h3 class="card-title">Konfigurasi Harga</h3>

                        <div id="harga-dasar-section" class="hidden">
                            <div class="form-group">
                                <label class="form-label">Harga Dasar (Rp) <span class="text-red">*</span></label>
                                <input type="number" name="harga_dasar" id="harga_dasar" class="custom-input" placeholder="Contoh: 50000">
                                <small style="color: #6b7280; display: block; margin-top: 4px;">Harga awal sebelum ditambah variasi custom.</small>
                            </div>
                        </div>

                        <div id="varian-section" class="hidden">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <span style="font-size: 13px; color: #6b7280;">Atur ukuran dan stok.</span>
                                <button type="button" id="tambah-varian" class="btn-add-varian">
                                    + Tambah Varian
                                </button>
                            </div>

                            <div id="varian-container"></div>

                            <div id="empty-msg" style="text-align: center; padding: 20px; border: 2px dashed #e5e7eb; border-radius: 10px; color: #9ca3af; font-size: 13px;">
                                Belum ada varian. Klik tombol Tambah Varian.
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="custom-card">
                        <h3 class="card-title">Foto Produk</h3>

                        <label for="foto-input" class="upload-area">
                            <div style="margin-bottom: 12px;">
                                <svg width="48" height="48" fill="none" stroke="#9333ea" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 13a3 3 0 100-6 3 3 0 000 6z"></path>
                                </svg>
                            </div>
                            <span style="font-weight: 600; color: #9333ea; font-size: 15px;">Klik untuk Upload</span>
                            <p style="font-size: 12px; color: #9ca3af; margin-top: 4px;">Max 2MB (JPG/PNG)</p>
                            <input type="file" name="fotos[]" multiple accept="image/*" id="foto-input" style="display: none;" />
                        </label>

                        <div id="foto-preview" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-top: 15px;"></div>
                    </div>

                    <div class="custom-card">
                        <button type="submit" class="btn-save">Simpan Produk</button>
                        <a href="{{ route('produk.index') }}" class="btn-cancel">Batal</a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tipeSelect = document.getElementById('tipe_produk');
        const hargaDasarSection = document.getElementById('harga-dasar-section');
        const varianSection = document.getElementById('varian-section');
        const hargaDasarInput = document.getElementById('harga_dasar');
        const varianContainer = document.getElementById('varian-container');
        const emptyMsg = document.getElementById('empty-msg');

        // Logic Ganti Tipe
        function handleTipeChange() {
            const tipe = tipeSelect.value;
            if (tipe === 'custom') {
                hargaDasarSection.style.display = 'block';
                varianSection.style.display = 'none';
                hargaDasarInput.required = true;
            } else if (tipe === 'biasa') {
                hargaDasarSection.style.display = 'none';
                varianSection.style.display = 'block';
                hargaDasarInput.required = false;
                hargaDasarInput.value = '';
            } else {
                hargaDasarSection.style.display = 'none';
                varianSection.style.display = 'none';
            }
        }

        tipeSelect.addEventListener('change', handleTipeChange);
        if(tipeSelect.value) handleTipeChange();

        // Logic Tambah Varian
        let varianCount = 0;
        document.getElementById('tambah-varian').addEventListener('click', function() {
            varianCount++;
            emptyMsg.style.display = 'none';

            const div = document.createElement('div');
            div.className = 'varian-item';
            div.innerHTML = `
                <span style="font-size: 11px; font-weight: 700; color: #9333ea; text-transform: uppercase; display: block; margin-bottom: 8px;">VARIAN #${varianCount}</span>
                <span class="btn-remove">Hapus</span>
                <div class="varian-grid">
                    <div>
                        <label class="form-label" style="font-size: 12px;">Ukuran</label>
                        <select name="varian[${varianCount}][ukuran_detail_id]" class="custom-select" required>
                            <option value="">Pilih...</option>
                            @foreach(\App\Models\M_UkuranDetail::all() as $ukuran)
                            <option value="{{ $ukuran->id_ukuran_detail }}">{{ $ukuran->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 12px;">Harga (+)</label>
                        <input type="number" name="varian[${varianCount}][harga_tambahan]" class="custom-input" placeholder="0">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 12px;">Stok</label>
                        <input type="number" name="varian[${varianCount}][stok]" class="custom-input" placeholder="0" required>
                    </div>
                </div>
            `;

            varianContainer.appendChild(div);

            div.querySelector('.btn-remove').addEventListener('click', function() {
                div.remove();
                if(varianContainer.children.length === 0) emptyMsg.style.display = 'block';
            });
        });

        // Logic Preview Foto
        document.getElementById('foto-input').addEventListener('change', function(e) {
            const preview = document.getElementById('foto-preview');
            preview.innerHTML = '';
            Array.from(this.files).forEach(file => {
                if(file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '100%';
                        img.style.height = '70px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '8px';
                        img.style.border = '1px solid #e5e7eb';
                        preview.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    });
</script>
@endsection
