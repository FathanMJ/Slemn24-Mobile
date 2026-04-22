@extends('layout.V_template')
@section('title', 'Custom Order')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Custom Order</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('custom.index') }}" class="mb-4">
      <div class="flex items-center gap-3">
        <select name="status" class="block w-56 mt-1 text-sm dark:text-gray-300 dark:bg-gray-700 form-select">
          <option value="">Semua Status</option>
          @php $opts = ['menunggu'=>'Menunggu','disetujui'=>'Disetujui','revisi'=>'Revisi','produksi'=>'Produksi','selesai'=>'Selesai']; @endphp
          @foreach($opts as $k=>$v)
            <option value="{{ $k }}" {{ ($status??'')===$k ? 'selected' : '' }}>{{ $v }}</option>
          @endforeach
        </select>
        <button class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Filter</button>
      </div>
    </form>

    <div class="w-full overflow-hidden rounded-lg shadow-xs">
      <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap">
          <thead>
            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">ID</th>
              <th class="px-4 py-3">Pelanggan</th>
              <th class="px-4 py-3">Produk</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Tanggal</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse ($orders as $o)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $o->id_custom_order }}</td>
              <td class="px-4 py-3 text-sm">{{ optional(optional($o->orderItem)->pesanan->pelanggan)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">{{ optional(optional($o->orderItem)->varian->produk)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">
                @php
                  $statusValue = $o->status ?? '-';
                  $statusColors = [
                    'menunggu' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100',
                    'disetujui' => 'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100',
                    'revisi' => 'bg-orange-100 text-orange-800 dark:bg-orange-700 dark:text-orange-100',
                    'produksi' => 'bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100',
                    'selesai' => 'bg-purple-100 text-purple-800 dark:bg-purple-700 dark:text-purple-100',
                  ];
                  $colorClass = is_string($statusValue) && isset($statusColors[$statusValue]) 
                    ? $statusColors[$statusValue] 
                    : 'bg-gray-100 text-gray-800';
                @endphp
                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $colorClass }}">
                  {{ ucfirst($statusValue) }}
                </span>
              </td>
              <td class="px-4 py-3 text-sm">{{ optional($o->dibuat_pada)->format('d/m/Y H:i') ?? $o->dibuat_pada }}</td>
              <td class="px-4 py-3 text-sm">
                <a href="{{ route('custom.show', $o->id_custom_order) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Detail</a>
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada custom order.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
        {{ $orders->withQueryString()->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
