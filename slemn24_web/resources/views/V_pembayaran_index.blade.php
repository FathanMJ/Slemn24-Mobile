@extends('layout.V_template')
@section('title', 'Daftar Pembayaran')

@section('content')
<main class="h-full overflow-y-auto">
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Daftar Pembayaran
        </h2>

        @if ($message = Session::get('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400" role="alert">
            {{ $message }}
        </div>
        @endif

        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Pesanan</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($pembayarans as $pembayaran)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3 text-sm">
                                {{ $pembayaran->id_pembayaran }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                #{{ $pembayaran->pesanan->id_pesanan }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $pembayaran->pesanan->pelanggan->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ ucfirst($pembayaran->metode) }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'berhasil' => 'bg-green-100 text-green-800',
                                        'gagal' => 'bg-red-100 text-red-800',
                                        'refund' => 'bg-blue-100 text-blue-800'
                                    ];
                                    $colorClass = $statusColors[$pembayaran->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold leading-tight rounded-full {{ $colorClass }}">
                                    {{ ucfirst($pembayaran->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $pembayaran->dibuat_pada->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-2 text-sm">
                                    <a href="{{ route('pembayaran.show', $pembayaran->id_pembayaran) }}"
                                        class="px-3 py-1 font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-md active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                                        Detail
                                    </a>
                                    @if($pembayaran->status === 'pending')
                                    <form action="{{ route('pembayaran.update-status', $pembayaran->id_pembayaran) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="berhasil">
                                        <button type="submit" 
                                            class="px-3 py-1 font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-md active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green"
                                            onclick="return confirm('Konfirmasi pembayaran ini?')">
                                            Konfirmasi
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Menampilkan {{ $pembayarans->firstItem() ?? 0 }}-{{ $pembayarans->lastItem() ?? 0 }} dari {{ $pembayarans->total() }} data
                </span>
                <span class="col-span-2"></span>
                <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                    {{ $pembayarans->links() }}
                </span>
            </div>
        </div>
    </div>
</main>
@endsection









