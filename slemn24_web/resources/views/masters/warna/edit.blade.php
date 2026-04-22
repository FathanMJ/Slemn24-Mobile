@extends('layout.V_template')
@section('title', 'Edit Warna')
@section('content')
<main class="h-full overflow-y-auto"><div class="container px-6 mx-auto grid">
<h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Edit Warna</h2>
@if ($errors->any())<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-gray-800 dark:text-red-400"><ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form action="{{ route('warna.update', $item->id_warna) }}" method="POST" class="px-4 py-6 bg-white rounded-lg shadow-md dark:bg-gray-800">@csrf @method('PUT')
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
<label class="block text-sm">
  <span class="text-gray-700 dark:text-gray-400">Nama <span class="text-red-500">*</span></span>
  <input name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="50"
    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
    placeholder="Contoh: Merah, Biru, Hitam">
</label>
<label class="block text-sm">
  <span class="text-gray-700 dark:text-gray-400">Kode Hex</span>
  <div class="flex items-center gap-2 mt-1">
    <input type="text" name="kode_hex" value="{{ old('kode_hex', $item->kode_hex) }}" maxlength="7" pattern="#[0-9A-Fa-f]{6}"
      class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
      placeholder="#FF0000" id="kode_hex">
    <input type="color" id="color_picker" value="{{ old('kode_hex', $item->kode_hex ?: '#FFFFFF') }}" class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600 cursor-pointer">
  </div>
  <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: #RRGGBB (contoh: #FF0000 untuk merah)</p>
</label>
<label class="block text-sm md:col-span-2">
  <span class="text-gray-700 dark:text-gray-400">Preview Warna</span>
  <div class="mt-2 p-4 rounded border border-gray-300 dark:border-gray-600" id="preview_box" style="background-color: {{ old('kode_hex', $item->kode_hex ?: '#FFFFFF') }}; min-height: 60px;">
    <p class="text-sm text-gray-600 dark:text-gray-300" id="preview_text">Warna: {{ old('kode_hex', $item->kode_hex ?: 'Belum dipilih') }}</p>
  </div>
</label>
</div>
<div class="mt-4 flex justify-end space-x-2">
  <a href="{{ route('warna.index') }}" 
    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
    Batal
  </a>
  <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded hover:bg-purple-700">Update</button>
</div>
</form>
<script>
(function(){
  const hexInput = document.getElementById('kode_hex');
  const colorPicker = document.getElementById('color_picker');
  const previewBox = document.getElementById('preview_box');
  const previewText = document.getElementById('preview_text');
  
  function updatePreview(hex) {
    if (hex && /^#[0-9A-Fa-f]{6}$/.test(hex)) {
      previewBox.style.backgroundColor = hex;
      previewText.textContent = 'Warna: ' + hex;
      previewText.style.color = getContrastColor(hex);
    } else {
      previewBox.style.backgroundColor = '#FFFFFF';
      previewText.textContent = 'Pilih kode hex untuk melihat preview';
      previewText.style.color = '#666';
    }
  }
  
  function getContrastColor(hex) {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    const brightness = (r * 299 + g * 587 + b * 114) / 1000;
    return brightness > 128 ? '#000000' : '#FFFFFF';
  }
  
  if(hexInput && colorPicker) {
    hexInput.addEventListener('input', function(){
      let val = this.value;
      if (!val.startsWith('#')) val = '#' + val;
      if (/^#[0-9A-Fa-f]{0,6}$/i.test(val)) {
        this.value = val.toUpperCase();
        if (val.length === 7) {
          colorPicker.value = val;
          updatePreview(val);
        }
      }
    });
    
    colorPicker.addEventListener('input', function(){
      hexInput.value = this.value.toUpperCase();
      updatePreview(this.value);
    });
    
    // Initialize
    if(hexInput.value) {
      colorPicker.value = hexInput.value;
      updatePreview(hexInput.value);
    }
  }
})();
</script>
</div></main>@endsection

