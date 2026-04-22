@extends('layout.V_template')
@section('title', 'Detail Produk')

@section('content')
<main class="h-full overflow-y-auto">
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Detail Produk
        </h2>

        <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">ID Produk:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $produk->id_produk }}</p>
                </div>

                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Nama:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $produk->nama }}</p>
                </div>

                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Harga Dasar:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">Rp {{ number_format($produk->harga_dasar, 0, ',', '.') }}</p>
                </div>

                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Kategori:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $produk->kategori->nama ?? '-' }}</p>
                </div>
            </div>

            <div class="mb-4">
                <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Deskripsi:</span>
                <p class="text-lg text-gray-800 dark:text-gray-300">{{ $produk->deskripsi ?? 'Tidak ada deskripsi' }}</p>
            </div>

            <hr class="my-4 dark:border-gray-700">

            <div class="mb-4">
                <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Galeri Foto ({{ $produk->fotos->count() }} foto):</span>
                <div class="flex flex-wrap gap-4 mt-2">
                    @forelse($produk->fotos as $foto)
                        @php
                            // Path di database: 'public/produk/xxx.jpg'
                            // Hapus 'public/' dan gunakan asset('storage/...')
                            $path = $foto->nama_file;
                            if (strpos($path, 'public/') === 0) {
                                $path = substr($path, 7); // Hapus 'public/'
                            }
                            $url = asset('storage/' . $path);
                        @endphp
                        <div class="relative group">
                            <a href="{{ $url }}" target="_blank" class="block">
                                <img src="{{ $url }}" alt="Foto Produk" class="h-32 w-32 object-cover rounded-lg shadow-md hover:opacity-75 transition-opacity" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'128\' height=\'128\'%3E%3Crect fill=\'%23ddd\' width=\'128\' height=\'128\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3EImage Not Found%3C/text%3E%3C/svg%3E';">
                            </a>
                            <form action="{{ route('produk.destroyFoto', $foto->id) }}" method="POST" class="absolute -top-2 -right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus foto ini?')" class="bg-red-600 text-white rounded-full p-1 hover:bg-red-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-lg text-gray-800 dark:text-gray-300">Tidak ada foto.</p>
                    @endforelse
                </div>
            </div>

            <hr class="my-4 dark:border-gray-700">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Dibuat Pada:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $produk->dibuat_pada->format('d/m/Y H:i') }}</p>
                </div>

                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Diperbarui Pada:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $produk->diperbarui_pada->format('d/m/Y H:i') }}</p>
                </div>
            </div>

        </div>

        <div class="mb-8">
            <a href="{{ route('produk.index') }}"
                class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</main>
@endsection
