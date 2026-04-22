@extends('layout.V_template')
@section('title', 'Room Chat')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Room #{{ $room->id_chat_room ?? $room->id }}</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <div class="px-4 py-3 mb-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Pesan</h3>
      <div class="space-y-3 max-h-[50vh] overflow-y-auto">
        @forelse($messages as $m)
          <div class="p-3 rounded border border-gray-200 dark:border-gray-700 {{ $m->sender_type==='admin' ? 'bg-purple-50 dark:bg-gray-700' : 'bg-gray-50 dark:bg-gray-900' }}">
            <div class="text-xs text-gray-500 mb-1">{{ $m->sender_type }} • {{ $m->dikirim_pada }}</div>
            @if($m->content)
              <div class="text-sm text-gray-700 dark:text-gray-300">{{ $m->content }}</div>
            @endif
            @if($m->file_path)
              <div class="mt-1"><a class="text-sm text-purple-600 hover:underline" target="_blank" href="{{ Storage::url($m->file_path) }}">Lihat file</a></div>
            @endif
          </div>
        @empty
          <div class="text-sm text-gray-500">Belum ada pesan.</div>
        @endforelse
      </div>
    </div>

    <div class="px-4 py-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <h3 class="mb-3 font-semibold text-gray-700 dark:text-gray-200">Kirim Pesan</h3>
      <form method="POST" action="{{ route('chat.send', $room->id_chat_room ?? $room->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
          <label class="block text-sm md:col-span-3">
            <span class="text-gray-700 dark:text-gray-400">Pesan</span>
            <input type="text" name="content" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none">
          </label>
          <label class="block text-sm">
            <span class="text-gray-700 dark:text-gray-400">File (opsional)</span>
            <input type="file" name="file" class="block w-full mt-1 text-sm text-gray-700 dark:text-gray-300" />
          </label>
        </div>
        <div class="mt-4">
          <button class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Kirim</button>
        </div>
      </form>
    </div>

  </div>
</main>
@endsection
