@extends('layout.V_template')
@section('title', 'Laporan')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Laporan Penjualan</h2>

    <form method="GET" action="{{ route('laporan.index') }}" class="mb-6">
      <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
        <label class="block text-sm">
          <span class="text-gray-700 dark:text-gray-400">Periode</span>
          <select name="range" class="block w-full mt-1 text-sm dark:bg-gray-700">
            @php $opts=['hari'=>'Harian','bulan'=>'Bulanan','tahun'=>'Tahunan','custom'=>'Custom']; @endphp
            @foreach($opts as $k=>$v)
              <option value="{{ $k }}" {{ ($range??'bulan')===$k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
          </select>
        </label>
        <label class="block text-sm">
          <span class="text-gray-700 dark:text-gray-400">Dari</span>
          <input type="date" name="dari" value="{{ $dari }}" class="block w-full mt-1 text-sm dark:bg-gray-700" />
        </label>
        <label class="block text-sm">
          <span class="text-gray-700 dark:text-gray-400">Sampai</span>
          <input type="date" name="sampai" value="{{ $sampai }}" class="block w-full mt-1 text-sm dark:bg-gray-700" />
        </label>
        <div class="flex items-end">
          <button class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Terapkan</button>
        </div>
      </div>
      <div class="mt-3">
        <a href="{{ route('laporan.export', request()->only(['range','dari','sampai'])) }}" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">Export CSV</a>
      </div>
    </form>

    <div class="grid gap-6 mb-6 md:grid-cols-4">
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <p class="text-sm text-gray-600 dark:text-gray-400">Total Pesanan</p>
        <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ $ringkasan['total_pesanan'] ?? 0 }}</p>
      </div>
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <p class="text-sm text-gray-600 dark:text-gray-400">Total Omzet</p>
        <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">Rp {{ number_format($ringkasan['total_omzet'] ?? 0,0,',','.') }}</p>
      </div>
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <p class="text-sm text-gray-600 dark:text-gray-400">Jumlah Pembayaran</p>
        <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ $ringkasan['total_pembayaran'] ?? 0 }}</p>
      </div>
      <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <p class="text-sm text-gray-600 dark:text-gray-400">Custom Order</p>
        <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ $ringkasan['total_custom_order'] ?? 0 }}</p>
      </div>
    </div>

    <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Pesanan Terbaru</h3>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="text-xs font-semibold text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">ID</th>
              <th class="px-4 py-3">Pelanggan</th>
              <th class="px-4 py-3">Total</th>
              <th class="px-4 py-3">Tanggal</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($recentPesanan as $p)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $p->id_pesanan }}</td>
              <td class="px-4 py-3 text-sm">{{ optional($p->pelanggan)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">Rp {{ number_format($p->total ?? 0,0,',','.') }}</td>
              <td class="px-4 py-3 text-sm">{{ $p->dibuat_pada->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Tidak ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
@endsection
