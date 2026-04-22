@extends('layout.V_template')
@section('title', 'Daftar Produk')

@section('content')
<main class="h-full overflow-y-auto">
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Daftar Produk
        </h2>

        <div class="mb-4">
            <a href="{{ route('produk.create') }}"
                class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Tambah Produk Baru
            </a>
        </div>

        @if ($message = Session::get('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400" role="alert">
            {{ $message }}
        </div>
        @endif

        @if ($fotoErrors = Session::get('foto_errors'))
        <div class="p-4 mb-4 text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-gray-800 dark:text-yellow-400" role="alert">
            <strong>Peringatan:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach($fotoErrors as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">ID</th> <th class="px-4 py-3">Foto Utama</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Harga Dasar/Biasa</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($produks as $produk)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3 text-sm">
                                {{ $produk->id_produk }} </td>
                            <td class="px-4 py-3">
                                @if($foto_pertama = $produk->fotos->first())
                                    @php
                                        // Path di database biasanya: 'public/produk/xxx.jpg'
                                        // Untuk URL, hapus 'public/' dan gunakan asset('storage/...')
                                        $path = $foto_pertama->nama_file;
                                        
                                        // Hapus 'public/' dari awal path jika ada
                                        if (strpos($path, 'public/') === 0) {
                                            $path = substr($path, 7); // Hapus 'public/'
                                        }
                                        
                                        // Generate URL menggunakan asset() helper
                                        // asset('storage/produk/xxx.jpg') akan mengarah ke public/storage/produk/xxx.jpg
                                        $url = asset('storage/' . $path);
                                    @endphp
                                    <img src="{{ $url }}" alt="Foto Produk" class="w-16 h-16 object-cover rounded" 
                                         onerror="console.error('Failed to load image: {{ $url }}'); this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'64\' height=\'64\'%3E%3Crect fill=\'%23ddd\' width=\'64\' height=\'64\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\' font-size=\'10\'%3ENo Image%3C/text%3E%3C/svg%3E';"
                                         style="max-width: 64px; max-height: 64px;">
                                @else
                                    <span class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded-full">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $produk->nama }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($produk->tipe_produk === 'custom')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                        🧵 Custom
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        🛒 Biasa
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($produk->tipe_produk === 'custom')
                                    Rp {{ number_format($produk->harga_dasar ?? 0, 0, ',', '.') }}
                                @else
                                    Rp {{ number_format($produk->harga_biasa ?? 0, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($produk->tipe_produk === 'biasa')
                                    @php
                                        // Gunakan stok dari produk.stok (sudah dihitung dari varian)
                                        $totalStok = $produk->stok ?? $produk->varian->sum('stok');
                                    @endphp
                                    @if($totalStok > 0)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                            {{ $totalStok }} pcs
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                            Habis
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $produk->kategori->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('produk.destroy', $produk->id_produk) }}" method="POST" class="flex items-center space-x-2 text-sm">
                                    <a href="{{ route('produk.show', $produk->id_produk) }}"
                                        class="px-3 py-1 font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-md active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                                        Show
                                    </a>
                                    <a href="{{ route('produk.edit', $produk->id_produk) }}"
                                        class="px-3 py-1 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                                        Edit
                                    </a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-md active:bg-red-600 hover:bg-red-700 focus:outline-none focus:shadow-outline-red"
                                        onclick="return confirm('Apakah Anda yakin?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data produk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Menampilkan {{ $produks->firstItem() ?? 0 }}-{{ $produks->lastItem() ?? 0 }} dari {{ $produks->total() }} data
                </span>
                <span class="col-span-2"></span>
                <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                    {{ $produks->links() }}
                </span>
            </div>
        </div>
    </div>
</main>
@endsection
