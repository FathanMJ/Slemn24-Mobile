@extends('layout.V_template')
@section('title', 'Detail Pelanggan')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Detail Pelanggan</h2>

    <div class="grid gap-6 mb-8 md:grid-cols-2">
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Informasi</h3>
        <p class="text-sm text-gray-600 dark:text-gray-300">Nama: {{ $p->nama }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Email: {{ $p->email }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Telepon: {{ $p->telepon ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Alamat: {{ $p->alamat ?? '-' }}</p>
      </div>
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Akun</h3>
        <p class="text-sm text-gray-600 dark:text-gray-300">User ID: {{ optional($p->user)->id_user ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Nama Akun: {{ optional($p->user)->nama ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Role: {{ optional($p->user)->role ?? '-' }}</p>
      </div>
    </div>

    <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Pesanan</h3>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="text-xs font-semibold text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">ID</th>
              <th class="px-4 py-3">Total</th>
              <th class="px-4 py-3">Tanggal</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($p->pesanan as $ps)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $ps->id_pesanan }}</td>
              <td class="px-4 py-3 text-sm">Rp {{ number_format($ps->total ?? 0,0,',','.') }}</td>
              <td class="px-4 py-3 text-sm">{{ optional($ps->dibuat_pada)->format('d/m/Y H:i') ?? $ps->dibuat_pada }}</td>
              <td class="px-4 py-3 text-sm"><a class="text-purple-600 hover:underline" href="{{ route('pesanan.show', $ps->id_pesanan) }}">Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada pesanan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-6">
      <a href="{{ route('pelanggan.index') }}" 
        class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">
        Kembali ke Daftar Pelanggan
      </a>
    </div>
  </div>
</main>
@endsection
