@extends('layout.V_template')
@section('title', 'Edit Ukuran Detail')
@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Edit Ukuran Detail</h2>

    @if ($errors->any())
    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-gray-800 dark:text-red-400">
      <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('ukuran-detail.update', $item->id_ukuran_detail) }}" method="POST" class="px-4 py-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
      @csrf @method('PUT')
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <label class="block text-sm">
          <span class="text-gray-700 dark:text-gray-400">Nama</span>
          <input name="nama" value="{{ old('nama', $item->nama) }}" required
            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
        </label>
        <label class="block text-sm">
          <span class="text-gray-700 dark:text-gray-400">Harga Tambahan</span>
          <input type="number" step="0.01" min="0" name="harga_tambahan_ukuran_detail" value="{{ old('harga_tambahan_ukuran_detail', $item->harga_tambahan_ukuran_detail) }}"
            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
        </label>
      </div>
      <div class="mt-4 flex justify-end space-x-2">
        <a href="{{ route('ukuran-detail.index') }}" 
          class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
          Batal
        </a>
        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded hover:bg-purple-700">
          Update
        </button>
      </div>
    </form>
  </div>
</main>
@endsection
