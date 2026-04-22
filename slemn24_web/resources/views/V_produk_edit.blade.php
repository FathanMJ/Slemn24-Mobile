@extends('layout.V_template')
@section('title', 'Edit Produk')

@section('content')
<style>
    /* --- Layout & General --- */
    .custom-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 60px;
    }

    .custom-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        margin-top: 24px;
    }

    .custom-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 1024px) {
        .custom-grid {
            grid-template-columns: 2fr 1fr; /* Kiri 66%, Kanan 33% */
        }
    }

    /* --- Card Style --- */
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

    /* --- Inputs --- */
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }

    .custom-input, .custom-select, .custom-textarea {
        width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 10px;
        font-size: 14px; background-color: #fff; transition: all 0.2s;
    }
    .custom-input:focus, .custom-select:focus, .custom-textarea:focus {
        outline: none; border-color: #9333ea; box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.1);
    }

    /* --- Varian --- */
    .varian-item {
        background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px;
        padding: 16px; margin-bottom: 12px; position: relative;
    }
    .btn-add-varian {
        background-color: #9333ea; color: white; border: none; padding: 8px 16px;
        border-radius: 8px; font-size: 12px; cursor: pointer; font-weight: 600;
    }
    .btn-remove { color: #ef4444; cursor: pointer; font-size: 12px; position: absolute; top: 12px; right: 12px; font-weight: 600; }

    /* --- Upload Area --- */
    .upload-area {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        min-height: 160px; border: 2px dashed #d8b4fe; background-color: #faf5ff;
        border-radius: 12px; padding: 20px; cursor: pointer; text-align: center; transition: all 0.2s;
    }
    .upload-area:hover { background-color: #f3e8ff; border-color: #9333ea; }

    /* --- Existing Photos --- */
    .photo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
    .photo-item { position: relative; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb; height: 80px; }
    .photo-item img { width: 100%; height: 100%; object-fit: cover; }
    .btn-delete-photo {
        position: absolute; top: 4px; right: 4px; background: rgba(239, 68, 68, 0.9); color: white;
        width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; border: none; cursor: pointer; font-size: 14px;
    }

    /* --- Buttons --- */
    .btn-save { width: 100%; background-color: #9333ea; color: white; padding: 12px; border-radius: 10px; font-weight: 600; border: none; cursor: pointer; }
    .btn-save:hover { background-color: #7e22ce; }
    .btn-cancel { width: 100%; display: block; text-align: center; background-color: #f3f4f6; color: #374151; padding: 12px; border-radius: 10px; font-weight: 600; margin-top: 10px; text-decoration: none;}
    .btn-danger { width: 100%; background-color: #ef4444; color: white; padding: 12px; border-radius: 10px; font-weight: 600; border: none; cursor: pointer; }
    .btn-danger:hover { background-color: #dc2626; }

    .text-red { color: #ef4444; }
    .hidden { display: none; }
</style>

<main class="h-full overflow-y-auto bg-gray-50">
    <div class="custom-container px-6">

        <div class="custom-header">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Edit Produk</h2>
                <p class="text-sm text-gray-500">{{ $produk->nama }} (ID: {{ $produk->id_produk }})</p>
            </div>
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

        @if ($message = Session::get('success'))
        <div style="background: #f0fdf4; border-left: 4px solid #22c55e; padding: 15px; border-radius: 8px; margin-bottom: 20px; color: #15803d;">
            {{ $message }}
        </div>
        @endif

        @php
            $isCustom = old('tipe_produk', $produk->tipe_produk) === 'custom';
            $isBiasa = old('tipe_produk', $produk->tipe_produk) === 'biasa';
            $initialVarianCount = $produk->varian->count() ?? 0;
        @endphp

        <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" id="form-produk">
            @csrf
            @method('PUT')

            <div class="custom-grid">

                <div>
                    <div class="custom-card">
                        <h3 class="card-title">Informasi Dasar</h3>

                        <div class="form-group">
                            <label class="form-label">Nama Produk <span class="text-red">*</span></label>
                            <input type="text" name="nama" class="custom-input" value="{{ old('nama', $produk->nama) }}" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id" class="custom-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach(\App\Models\M_KategoriProduk::all() as $kategori)
                                        <option value="{{ $kategori->id_kategori }}" {{ old('kategori_id', $produk->kategori_id) == $kategori->id_kategori ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tipe Produk <span class="text-red">*</span></label>
                                <select name="tipe_produk" id="tipe_produk" class="custom-select" required>
                                    <option value="biasa" {{ $isBiasa ? 'selected' : '' }}>📦 Produk Stok (Ready)</option>
                                    <option value="custom" {{ $isCustom ? 'selected' : '' }}>✨ Produk Custom</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="5" class="custom-textarea">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        </div>
                    </div>

                    <div class="custom-card">
                        <h3 class="card-title">Konfigurasi Harga</h3>

                        <div id="harga-dasar-section" class="{{ $isCustom ? '' : 'hidden' }}">
                            <div class="form-group">
                                <label class="form-label">Harga Dasar (Rp) <span class="text-red">*</span></label>
                                <input type="number" name="harga_dasar" id="harga_dasar" class="custom-input" value="{{ old('harga_dasar', $produk->harga_dasar) }}">
                                <small style="color: #6b7280; margin-top: 4px; display: block;">Untuk produk custom.</small>
                            </div>
                        </div>

                        <div id="varian-section" class="{{ $isBiasa ? '' : 'hidden' }}">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <span style="font-size: 13px; color: #6b7280;">Edit varian yang ada atau tambah baru.</span>
                                <button type="button" id="tambah-varian" class="btn-add-varian">+ Tambah Varian</button>
                            </div>

                            <div id="varian-container">
                                @if($isBiasa && $produk->varian->count() > 0)
                                    @foreach($produk->varian as $index => $varian)
                                        <div class="varian-item">
                                            <span class="btn-remove hapus-varian-existing">Hapus</span>
                                            <input type="hidden" name="varian[{{ $index + 1 }}][id_varian]" value="{{ $varian->id_varian }}">

                                            <div style="font-size: 12px; font-weight: bold; color: #9333ea; margin-bottom: 8px;">VARIAN (ID: {{ $varian->id_varian }})</div>

                                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                                                <div>
                                                    <label class="form-label" style="font-size: 12px;">Ukuran</label>
                                                    <select name="varian[{{ $index + 1 }}][ukuran_detail_id]" class="custom-select" required>
                                                        <option value="">Pilih</option>
                                                        @foreach(\App\Models\M_UkuranDetail::all() as $ukuran)
                                                        <option value="{{ $ukuran->id_ukuran_detail }}" {{ $varian->ukuran_detail_id == $ukuran->id_ukuran_detail ? 'selected' : '' }}>
                                                            {{ $ukuran->nama }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="form-label" style="font-size: 12px;">Harga (+)</label>
                                                    <input type="number" name="varian[{{ $index + 1 }}][harga_tambahan]" class="custom-input" value="{{ $varian->harga_tambahan }}">
                                                </div>
                                                <div>
                                                    <label class="form-label" style="font-size: 12px;">Stok</label>
                                                    <input type="number" name="varian[{{ $index + 1 }}][stok]" class="custom-input" value="{{ $varian->stok }}" required>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div id="empty-msg" class="{{ ($isBiasa && $produk->varian->count() > 0) ? 'hidden' : '' }}" style="text-align: center; padding: 20px; border: 2px dashed #e5e7eb; border-radius: 10px; color: #9ca3af; font-size: 13px;">
                                Belum ada varian.
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="custom-card">
                        <h3 class="card-title">Foto Produk</h3>

                        @if($produk->fotos->count() > 0)
                            <label class="form-label" style="font-size: 12px;">Foto Saat Ini:</label>
                            <div class="photo-grid">
                                @foreach($produk->fotos as $foto)
                                    @php
                                        $path = str_replace('public/', '', $foto->nama_file);
                                        $url = asset('storage/' . $path);
                                    @endphp
                                    <div class="photo-item">
                                        <img src="{{ $url }}" alt="Foto">
                                        <button type="button" class="btn-delete-photo" onclick="confirmDeleteFoto('{{ $foto->id }}')">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <label class="form-label" style="font-size: 12px;">Upload Foto Baru:</label>
                        <label for="foto-input-new" class="upload-area">
                            <div style="margin-bottom: 8px;">
                                <svg width="32" height="32" fill="none" stroke="#9333ea" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <span style="font-weight: 600; color: #9333ea; font-size: 13px;">Klik untuk Tambah</span>
                            <input type="file" name="fotos[]" multiple accept="image/*" id="foto-input-new" style="display: none;" />
                        </label>
                        <div id="foto-preview-new" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 5px; margin-top: 10px;"></div>
                    </div>

                    <div class="custom-card">
                        <button type="submit" class="btn-save">Simpan Perubahan</button>
                        <a href="{{ route('produk.index') }}" class="btn-cancel">Batal</a>
                    </div>

                    <div class="custom-card" style="border-color: #fecaca; background-color: #fef2f2;">
                        <h3 class="card-title" style="color: #ef4444; border-color: #fecaca;">Zona Bahaya</h3>
                        <p style="font-size: 12px; color: #b91c1c; margin-bottom: 12px;">
                            Menghapus produk ini tidak dapat dibatalkan.
                        </p>
                        <button type="button" class="btn-danger" onclick="confirmDeleteProduk()">
                            Hapus Produk
                        </button>
                    </div>
                </div>

            </div>
        </form>

        <form id="form-delete-produk" action="{{ route('produk.destroy', $produk->id_produk) }}" method="POST" class="hidden">
            @csrf @method('DELETE')
        </form>

        @foreach($produk->fotos as $foto)
            <form id="form-delete-foto-{{ $foto->id }}" action="{{ route('produk.destroyFoto', $foto->id) }}" method="POST" class="hidden">
                @csrf @method('DELETE')
            </form>
        @endforeach

    </div>
</main>

<script>
    // Fungsi Konfirmasi Hapus Foto
    function confirmDeleteFoto(id) {
        if(confirm('Yakin hapus foto ini?')) {
            document.getElementById('form-delete-foto-' + id).submit();
        }
    }

    // Fungsi Konfirmasi Hapus Produk
    function confirmDeleteProduk() {
        if(confirm('PERINGATAN: Anda yakin ingin menghapus produk ini secara permanen?')) {
            document.getElementById('form-delete-produk').submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tipeSelect = document.getElementById('tipe_produk');
        const hargaDasarSection = document.getElementById('harga-dasar-section');
        const varianSection = document.getElementById('varian-section');
        const hargaDasarInput = document.getElementById('harga_dasar');
        const varianContainer = document.getElementById('varian-container');
        const emptyMsg = document.getElementById('empty-msg');

        // --- Logic Tipe Produk ---
        function handleTipeChange() {
            const tipe = tipeSelect.value;
            if (tipe === 'custom') {
                hargaDasarSection.classList.remove('hidden');
                varianSection.classList.add('hidden');
                hargaDasarInput.required = true;
            } else {
                hargaDasarSection.classList.add('hidden');
                varianSection.classList.remove('hidden');
                hargaDasarInput.required = false;
            }
        }
        tipeSelect.addEventListener('change', handleTipeChange);
        // Init state handled by PHP class hidden logic, but good to run once just in case
        // handleTipeChange();

        // --- Logic Hapus Varian Existing ---
        document.querySelectorAll('.hapus-varian-existing').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Hapus varian ini? (Akan terhapus saat disimpan)')) {
                    this.closest('.varian-item').remove();
                    if(varianContainer.children.length === 0) emptyMsg.classList.remove('hidden');
                }
            });
        });

        // --- Logic Tambah Varian Baru ---
        // Mulai counter dari jumlah varian yang sudah ada + 1 agar index tidak bentrok
        let varianCount = {{ $produk->varian->count() + 1 }};

        document.getElementById('tambah-varian').addEventListener('click', function() {
            emptyMsg.classList.add('hidden');

            const div = document.createElement('div');
            div.className = 'varian-item';
            div.innerHTML = `
                <span class="btn-remove">Hapus</span>
                <div style="font-size: 12px; font-weight: bold; color: #10b981; margin-bottom: 8px;">VARIAN BARU</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                    <div>
                        <label class="form-label" style="font-size: 12px;">Ukuran</label>
                        <select name="varian[${varianCount}][ukuran_detail_id]" class="custom-select" required>
                            <option value="">Pilih</option>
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
            varianCount++;

            div.querySelector('.btn-remove').addEventListener('click', function() {
                div.remove();
                if(varianContainer.children.length === 0) emptyMsg.classList.remove('hidden');
            });
        });

        // --- Logic Preview Foto Baru ---
        document.getElementById('foto-input-new').addEventListener('change', function(e) {
            const preview = document.getElementById('foto-preview-new');
            preview.innerHTML = '';
            Array.from(this.files).forEach(file => {
                if(file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '100%'; img.style.height = '60px';
                        img.style.objectFit = 'cover'; img.style.borderRadius = '6px';
                        preview.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    });
</script>
@endsection
