@extends('layout.V_template')
@section('title', 'Pengaturan')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Pengaturan Sistem</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('pengaturan.update') }}" enctype="multipart/form-data" class="px-4 py-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
      @csrf
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <label class="block text-sm"><span class="text-gray-700 dark:text-gray-400">Nama Toko</span>
          <input name="nama_toko" value="{{ $settings['nama_toko'] ?? '' }}" class="block w-full mt-1 text-sm dark:bg-gray-700"></label>
        <label class="block text-sm"><span class="text-gray-700 dark:text-gray-400">Kurir Default</span>
          <input name="kurir_default" value="{{ $settings['kurir_default'] ?? '' }}" class="block w-full mt-1 text-sm dark:bg-gray-700"></label>
        <label class="block text-sm md:col-span-2"><span class="text-gray-700 dark:text-gray-400">Alamat Toko</span>
          <input name="alamat_toko" value="{{ $settings['alamat_toko'] ?? '' }}" class="block w-full mt-1 text-sm dark:bg-gray-700"></label>
        <label class="block text-sm"><span class="text-gray-700 dark:text-gray-400">Metode Bayar Default</span>
          <input name="metode_bayar_default" value="{{ $settings['metode_bayar_default'] ?? '' }}" class="block w-full mt-1 text-sm dark:bg-gray-700"></label>
        <label class="block text-sm"><span class="text-gray-700 dark:text-gray-400">Logo (jpg/png)</span>
          <input type="file" name="logo" class="block w-full mt-1 text-sm" />
          @if (!empty($settings['logo']))
            <div class="mt-2"><img src="{{ Storage::url($settings['logo']) }}" alt="Logo" class="h-12"></div>
          @endif
        </label>
      </div>
      <div class="mt-4">
        <button class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded hover:bg-purple-700">Simpan</button>
      </div>
    </form>
  </div>
</main>
@endsection
