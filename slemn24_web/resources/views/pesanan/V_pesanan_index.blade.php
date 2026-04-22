@extends('layout.V_template')
@section('title', 'Pesanan')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Pesanan</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('pesanan.index') }}" class="mb-4">
      <div class="flex items-center gap-3">
        <select name="status" class="block w-48 mt-1 text-sm dark:text-gray-300 dark:bg-gray-700 form-select">
          <option value="">Semua Status</option>
          @php $opts = ['pending'=>'Pending','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai']; @endphp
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
              <th class="px-4 py-3">Total</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Tanggal</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse ($pesanan as $p)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $p->id_pesanan }}</td>
              <td class="px-4 py-3 text-sm">{{ optional($p->pelanggan)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">Rp {{ number_format($p->total ?? 0,0,',','.') }}</td>
              <td class="px-4 py-3 text-sm">
                @php
                  $statusValue = $p->status ?? $p->status_pembayaran ?? '-';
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
              </td>
              <td class="px-4 py-3 text-sm">{{ optional($p->dibuat_pada)->format('d/m/Y H:i') ?? $p->dibuat_pada }}</td>
              <td class="px-4 py-3 text-sm">
                <a href="{{ route('pesanan.show', $p->id_pesanan) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Detail</a>
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada pesanan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
        {{ $pesanan->withQueryString()->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
