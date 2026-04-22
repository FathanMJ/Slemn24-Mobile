@extends('layout.V_template')
@section('title', 'Detail Custom Order')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Detail Custom Order #{{ $order->id_custom_order }}</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 md:grid-cols-2 mb-8">
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Pelanggan & Pesanan</h3>
        <p class="text-sm text-gray-600 dark:text-gray-300">Pelanggan: {{ optional(optional($order->orderItem)->pesanan->pelanggan)->nama ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Produk: {{ optional(optional($order->orderItem)->varian->produk)->nama ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Varian ID: {{ optional($order->orderItem)->varian_id ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Status: {{ $order->status ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Tanggal: {{ optional($order->dibuat_pada)->format('d/m/Y H:i') ?? $order->dibuat_pada }}</p>
      </div>
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Detail Desain</h3>
        <p class="text-sm text-gray-600 dark:text-gray-300">Material: {{ optional($order->material)->nama ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Collar: {{ optional($order->collarType)->nama ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Ukuran opsional: {{ $order->ukuran_opsional ?? '-' }}</p>
        @if ($order->file_desain)
          <div class="mt-2">
            <a href="{{ Storage::url($order->file_desain) }}" target="_blank" class="text-sm text-purple-600 hover:underline">Lihat file desain</a>
          </div>
        @endif
        @if ($order->catatan)
          <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Catatan: {{ $order->catatan }}</p>
        @endif
      </div>
    </div>

    <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Ubah Status</h3>
      <form method="POST" action="{{ route('custom.update-status', $order->id_custom_order) }}">
        @csrf
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
          <label class="block text-sm">
            <span class="text-gray-700 dark:text-gray-400">Status</span>
            <select name="status" class="block w-full mt-1 text-sm dark:text-gray-300 dark:bg-gray-700 form-select">
              @php $opts = ['menunggu'=>'Menunggu','disetujui'=>'Disetujui','revisi'=>'Revisi','produksi'=>'Produksi','selesai'=>'Selesai']; @endphp
              @foreach($opts as $k=>$v)
              <option value="{{ $k }}" {{ ($order->status) === $k ? 'selected' : '' }}>{{ $v }}</option>
              @endforeach
            </select>
          </label>
          <label class="block text-sm md:col-span-2">
            <span class="text-gray-700 dark:text-gray-400">Catatan</span>
            <input type="text" name="catatan" value="{{ old('catatan', $order->catatan) }}" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none">
          </label>
        </div>
        <div class="mt-4">
          <button class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Simpan</button>
        </div>
      </form>
    </div>

    <div class="mt-6">
      <a href="{{ route('custom.index') }}" 
        class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">
        Kembali ke Daftar Custom Order
      </a>
    </div>
  </div>
</main>
@endsection
