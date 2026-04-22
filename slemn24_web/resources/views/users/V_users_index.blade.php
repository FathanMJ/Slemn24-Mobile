@extends('layout.V_template')
@section('title', 'Users')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Users</h2>

    @if (session('success'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
      <a href="{{ route('users.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700">Tambah User</a>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-xs">
      <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap">
          <thead>
            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">Nama</th>
              <th class="px-4 py-3">Email</th>
              <th class="px-4 py-3">Role</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            @forelse($users as $u)
            <tr class="text-gray-700 dark:text-gray-300">
              <td class="px-4 py-3 text-sm">{{ $u->nama }}</td>
              <td class="px-4 py-3 text-sm">{{ $u->email }}</td>
              <td class="px-4 py-3 text-sm">
                @php
                  $roleColors = [
                    'superadmin' => 'bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100',
                    'admin' => 'bg-purple-100 text-purple-800 dark:bg-purple-700 dark:text-purple-100',
                    'cs' => 'bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100',
                  ];
                  $colorClass = $roleColors[$u->role] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $colorClass }}">
                  {{ ucfirst($u->role) }}
                </span>
              </td>
              <td class="px-4 py-3 text-sm flex items-center gap-2">
                <a href="{{ route('users.edit', $u->id_user) }}" class="px-3 py-1 text-xs font-medium leading-5 text-white bg-purple-600 rounded hover:bg-purple-700">Edit</a>
                <form action="{{ route('users.destroy', $u->id_user) }}" method="POST" onsubmit="return confirm('Hapus user?')">
                  @csrf
                  @method('DELETE')
                  <button class="px-3 py-1 text-xs font-medium leading-5 text-white bg-red-600 rounded hover:bg-red-700">Hapus</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada user.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
        {{ $users->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
