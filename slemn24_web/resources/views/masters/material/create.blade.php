@extends('layout.V_template')
@section('title', 'Tambah Material')
@section('content')
<main class="h-full overflow-y-auto"><div class="container px-6 mx-auto grid">
<h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Tambah Material</h2>
@if ($errors->any())<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-gray-800 dark:text-red-400"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form action="{{ route('material.store') }}" method="POST" enctype="multipart/form-data" class="px-4 py-6 bg-white rounded-lg shadow-md dark:bg-gray-800">@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
<label class="block text-sm">
  <span class="text-gray-700 dark:text-gray-400">Nama</span>
  <input name="nama" value="{{ old('nama') }}" required
    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
</label>
<label class="block text-sm">
  <span class="text-gray-700 dark:text-gray-400">Harga Tambahan</span>
  <input type="number" step="0.01" min="0" name="harga_tambahan_material" value="{{ old('harga_tambahan_material') }}"
    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
</label>
<label class="block text-sm md:col-span-2">
  <span class="text-gray-700 dark:text-gray-400">Deskripsi</span>
  <textarea name="deskripsi" rows="3"
    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-textarea">{{ old('deskripsi') }}</textarea>
</label>
<label class="block text-sm md:col-span-2">
  <span class="text-gray-700 dark:text-gray-400">Foto (max 2MB, jpeg/png/jpg/webp)</span>
  <input id="foto" type="file" name="foto" accept="image/*"
    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
</label>
</div>
<div class="mt-4 flex justify-end space-x-2">
  <a href="{{ route('material.index') }}" 
    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
    Batal
  </a>
  <button type="submit" id="btnSubmit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded hover:bg-purple-700">Simpan</button>
</div>
</form>
<script>
(function(){
  const input = document.getElementById('foto');
  const submit = document.getElementById('btnSubmit');
  function checkSize(file){ return file && file.size > 2 * 1024 * 1024; }
  if(input){
    input.addEventListener('change', function(){
      const f = this.files[0];
      if(checkSize(f)){
        alert('Upload gagal: ukuran foto melebihi 2MB.');
        this.value = '';
      }
    });
  }
  if(submit){
    submit.closest('form').addEventListener('submit', function(e){
      const f = input && input.files ? input.files[0] : null;
      if(checkSize(f)){
        e.preventDefault();
        alert('Upload gagal: ukuran foto melebihi 2MB.');
      }
    });
  }
})();
</script>
</div></main>@endsection
