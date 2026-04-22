@extends('layout.V_template')
@section('title', 'Pelanggan')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Pelanggan</h2>

    <form method="GET" action="{{ route('pelanggan.index') }}" class="mb-4">
      <div class="flex items-center gap-3">
        <input type="text" name="q" placeholder="Cari nama/email/telp" value="{{ $q }}" class="block w-64 mt-1 text-sm dark:bg-gray-700" />
        <button class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Cari</button>
      </div>
    </form>

    <div class="w-full overflow-hidden rounded-lg shadow-xs">
      <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap">
          <thead>
            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">Nama</th>
              <th class="px-4 py-3">Email</th>
              <th class="px-4 py-3">Telepon</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($pelanggan as $p)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $p->nama }}</td>
              <td class="px-4 py-3 text-sm">{{ $p->email }}</td>
              <td class="px-4 py-3 text-sm">{{ $p->telepon }}</td>
              <td class="px-4 py-3 text-sm">
                <a href="{{ route('pelanggan.show', $p->id_pelanggan) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Detail</a>
              </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Tidak ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
        {{ $pelanggan->withQueryString()->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
