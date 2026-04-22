@extends('layout.V_template')
@section('title', 'Detail Pesanan')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Detail Pesanan #{{ $pesanan->id_pesanan }}</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 mb-8 md:grid-cols-2">
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Pelanggan</h3>
        <p class="text-sm text-gray-600 dark:text-gray-300">Nama: {{ optional($pesanan->pelanggan)->nama ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Email: {{ optional($pesanan->pelanggan)->email ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Telepon: {{ optional($pesanan->pelanggan)->telepon ?? '-' }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Alamat: {{ $pesanan->alamat_pengiriman ?? '-' }}</p>
      </div>
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Ringkasan</h3>
        <p class="text-sm text-gray-600 dark:text-gray-300">Total: Rp {{ number_format($pesanan->total ?? 0,0,',','.') }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">
          Status: 
          @php
            $statusValue = $pesanan->status ?? $pesanan->status_pembayaran ?? '-';
            $statusColors = [
              'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100',
              'diproses' => 'bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100',
              'dikirim' => 'bg-purple-100 text-purple-800 dark:bg-purple-700 dark:text-purple-100',
              'selesai' => 'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100',
            ];
            $colorClass = is_string($statusValue) && isset($statusColors[$statusValue]) 
              ? $statusColors[$statusValue] 
              : 'bg-gray-100 text-gray-800';
          @endphp
          <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $colorClass }}">
            {{ ucfirst($statusValue) }}
          </span>
        </p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Tanggal: {{ optional($pesanan->dibuat_pada)->format('d/m/Y H:i') ?? $pesanan->dibuat_pada }}</p>
      </div>
    </div>

    <div class="px-4 py-3 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Item Pesanan</h3>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="text-xs font-semibold text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">Produk</th>
              <th class="px-4 py-3">Varian</th>
              <th class="px-4 py-3">Jumlah</th>
              <th class="px-4 py-3">Harga</th>
              <th class="px-4 py-3">Subtotal</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($pesanan->orderItems as $it)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ optional(optional($it->varian)->produk)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">ID Varian: {{ $it->varian_id }}</td>
              <td class="px-4 py-3 text-sm">{{ $it->jumlah }}</td>
              <td class="px-4 py-3 text-sm">Rp {{ number_format($it->harga ?? 0,0,',','.') }}</td>
              <td class="px-4 py-3 text-sm">Rp {{ number_format(($it->jumlah * ($it->harga ?? 0)),0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Tidak ada item.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Ubah Status</h3>
        <form method="POST" action="{{ route('pesanan.update-status', $pesanan->id_pesanan) }}">
          @csrf
          <div class="flex items-center gap-3">
            <select name="status" required
              class="block w-48 mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-select">
              @php $opts = ['pending'=>'Pending','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai']; @endphp
              @foreach($opts as $k=>$v)
              <option value="{{ $k }}" {{ ($pesanan->status ?? $pesanan->status_pembayaran) === $k ? 'selected' : '' }}>{{ $v }}</option>
              @endforeach
            </select>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">
              Update Status
            </button>
          </div>
        </form>
      </div>

      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Input Pengiriman</h3>
        <form method="POST" action="{{ route('pesanan.input-pengiriman', $pesanan->id_pesanan) }}">
          @csrf
          <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
            <label class="block text-sm">
              <span class="text-gray-700 dark:text-gray-400">Kurir</span>
              <input type="text" name="kurir" required
                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                placeholder="Contoh: JNE, TIKI, POS">
            </label>
            <label class="block text-sm">
              <span class="text-gray-700 dark:text-gray-400">Layanan</span>
              <input type="text" name="layanan"
                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                placeholder="Contoh: REG, YES, OKE">
            </label>
            <label class="block text-sm">
              <span class="text-gray-700 dark:text-gray-400">Nomor Resi</span>
              <input type="text" name="resi" required
                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                placeholder="Nomor resi pengiriman">
            </label>
          </div>
          <div class="mt-4">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">
              Simpan Pengiriman
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="mt-6">
      <a href="{{ route('pesanan.index') }}" 
        class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">
        Kembali ke Daftar Pesanan
      </a>
    </div>

  </div>
</main>
@endsection
