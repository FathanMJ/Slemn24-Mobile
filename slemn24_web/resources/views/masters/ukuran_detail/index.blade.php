@extends('layout.V_template')
@section('title', 'Ukuran Detail')
@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Ukuran Detail</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
      <a href="{{ route('ukuran-detail.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Tambah</a>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-xs">
      <div class="w-full overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="text-xs font-semibold text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">Nama</th>
              <th class="px-4 py-3">Harga Tambahan</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($items as $it)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $it->nama }}</td>
              <td class="px-4 py-3 text-sm">Rp {{ number_format($it->harga_tambahan_ukuran_detail ?? 0,0,',','.') }}</td>
              <td class="px-4 py-3 text-sm flex flex-wrap gap-2">
                <a href="{{ route('ukuran-detail.edit', $it->id_ukuran_detail) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Edit</a>
                <form action="{{ route('ukuran-detail.destroy', $it->id_ukuran_detail) }}" method="POST" onsubmit="return confirm('Hapus data?')">
                  @csrf @method('DELETE')
                  <button class="px-3 py-1 text-xs font-medium leading-5 text-white bg-red-600 rounded hover:bg-red-700">Hapus</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-4 py-6 text-center text-sm text-gray-500">Tidak ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
        {{ $items->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
