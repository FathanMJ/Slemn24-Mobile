@extends('layout.V_template')
@section('title', 'Panjang Lengan')
@section('content')
<main class="h-full overflow-y-auto"><div class="container px-6 mx-auto grid">
<h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Panjang Lengan</h2>
@if (session('success'))<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>@endif
<div class="mb-4"><a href="{{ route('lengan.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Tambah</a></div>
<div class="w-full overflow-hidden rounded-lg shadow-xs"><div class="w-full overflow-x-auto">
<table class="w-full"><thead><tr class="text-xs font-semibold text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"><th class="px-4 py-3">Foto</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Harga Tambahan</th><th class="px-4 py-3">Aksi</th></tr></thead>
<tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
@forelse($items as $it)
<tr class="text-gray-700 dark:text-gray-300">
  <td class="px-4 py-3 text-sm">
    @if($it->foto)
      <img src="{{ asset('storage/' . $it->foto) }}" alt="Foto" class="h-12 w-12 object-cover rounded border border-gray-200 dark:border-gray-700" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'48\' height=\'48\'%3E%3Crect fill=\'%23ddd\' width=\'48\' height=\'48\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\' font-size=\'8\'%3ENo Image%3C/text%3E%3C/svg%3E';">
    @else
      <span class="text-xs text-gray-500">-</span>
    @endif
  </td>
  <td class="px-4 py-3 text-sm">{{ $it->nama }}</td>
  <td class="px-4 py-3 text-sm">Rp {{ number_format($it->harga_tambahan_panjang_lengan ?? 0,0,',','.') }}</td>
  <td class="px-4 py-3 text-sm"><a href="{{ route('lengan.edit', $it->id_panjang_lengan) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Edit</a><form action="{{ route('lengan.destroy', $it->id_panjang_lengan) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="px-3 py-1 text-xs font-medium leading-5 text-white bg-red-600 rounded hover:bg-red-700">Hapus</button></form></td>
</tr>
@empty
<tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Tidak ada data.</td></tr>
@endforelse
</tbody></table></div>
<div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">{{ $items->links() }}</div>
</div></div></main>@endsection
