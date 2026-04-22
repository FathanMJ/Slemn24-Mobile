@extends('layout.V_template')
@section('title', $title ?? 'Halaman')

@section('content')
<main class="h-full overflow-y-auto">
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
      {{ $title ?? 'Halaman' }}
    </h2>

    <div class="px-4 py-6 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
      <p class="text-gray-700 dark:text-gray-300">
        {{ $desc ?? 'Halaman ini masih dalam pengembangan.' }}
      </p>
    </div>
  </div>
</main>
@endsection
