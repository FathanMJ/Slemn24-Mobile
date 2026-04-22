@extends('layout.V_template')
@section('title', 'Chat')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Chat</h2>

    <div class="w-full overflow-hidden rounded-lg shadow-xs">
      <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap">
          <thead>
            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">Room ID</th>
              <th class="px-4 py-3">Pelanggan</th>
              <th class="px-4 py-3">Admin</th>
              <th class="px-4 py-3">Dibuat</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($rooms as $r)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $r->id_chat_room ?? $r->id }}</td>
              <td class="px-4 py-3 text-sm">{{ optional($r->pelanggan)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">{{ optional($r->admin)->nama ?? '-' }}</td>
              <td class="px-4 py-3 text-sm">{{ $r->dibuat_pada }}</td>
              <td class="px-4 py-3 text-sm">
                <a href="{{ route('chat.show', $r->id_chat_room ?? $r->id) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Buka</a>
              </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada room.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
        {{ $rooms->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
