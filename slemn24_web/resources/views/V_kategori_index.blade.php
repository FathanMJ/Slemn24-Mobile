@extends('layout.V_template')
@section('title', 'Daftar Kategori')

@section('content')
<main class="h-full overflow-y-auto">
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Daftar Kategori
        </h2>

        <div class="mb-4">
            <a href="{{ route('kategori.create') }}"
                class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Tambah Kategori Baru
            </a>
        </div>

        @if ($message = Session::get('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400" role="alert">
            {{ $message }}
        </div>
        @endif

        @if ($message = Session::get('error'))
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-gray-800 dark:text-red-400" role="alert">
            {{ $message }}
        </div>
        @endif

        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jumlah Produk</th>
                            <th class="px-4 py-3">Dibuat Pada</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($kategoris as $kategori)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3 text-sm">
                                {{ $kategori->id_kategori }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $kategori->nama }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $kategori->produk->count() }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $kategori->dibuat_pada->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}" method="POST" class="flex items-center space-x-2 text-sm">
                                    <a href="{{ route('kategori.show', $kategori->id_kategori) }}"
                                        class="px-3 py-1 font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-md active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                                        Show
                                    </a>
                                    <a href="{{ route('kategori.edit', $kategori->id_kategori) }}"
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
                            <td colspan="5" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data kategori.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Menampilkan {{ $kategoris->firstItem() ?? 0 }}-{{ $kategoris->lastItem() ?? 0 }} dari {{ $kategoris->total() }} data
                </span>
                <span class="col-span-2"></span>
                <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                    {{ $kategoris->links() }}
                </span>
            </div>
        </div>
    </div>
</main>
@endsection









