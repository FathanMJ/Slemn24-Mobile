@extends('layout.V_template')
@section('title', 'Detail Kategori')

@section('content')
<main class="h-full overflow-y-auto">
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Detail Kategori: {{ $kategori->nama }}
        </h2>

        <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">ID Kategori:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $kategori->id_kategori }}</p>
                </div>

                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Nama:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $kategori->nama }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Jumlah Produk:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $kategori->produk->count() }}</p>
                </div>

                <div class="mb-4">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Dibuat Pada:</span>
                    <p class="text-lg text-gray-800 dark:text-gray-300">{{ $kategori->dibuat_pada->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <hr class="my-4 dark:border-gray-700">

            <div class="mb-4">
                <span class="text-sm font-semibold text-gray-700 dark:text-gray-400">Produk dalam Kategori:</span>
                <div class="mt-2">
                    @forelse($kategori->produk as $produk)
                        <div class="flex items-center justify-between p-3 mb-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-gray-200">{{ $produk->nama }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Rp {{ number_format($produk->harga_dasar, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('produk.show', $produk->id_produk) }}"
                                class="px-3 py-1 text-sm font-medium text-blue-600 bg-blue-100 rounded-md hover:bg-blue-200">
                                Lihat
                            </a>
                        </div>
                    @empty
                        <p class="text-lg text-gray-800 dark:text-gray-300">Tidak ada produk dalam kategori ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mb-8">
            <a href="{{ route('kategori.index') }}"
                class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</main>
@endsection









