<aside
    class="z-20 hidden w-64 overflow-y-auto bg-white dark:bg-gray-800 md:block flex-shrink-0"
    >
    <div class="py-4 text-gray-300 dark:text-gray-200">
        <div class="flex justify-center pt-14 pb-10">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center p-2 rounded-lg transition-transform duration-300 hover:scale-105">
                <!-- Light mode logo -->
                <img src="/asset/LOGO-HITAM.png" alt="Slemn2a Logo" class="h-12 w-auto dark:hidden drop-shadow" />
                <!-- Dark mode logo (white version) -->
                <img src="/asset/LOGO-PUTIH.png" alt="Slemn2a Logo" class="h-12 w-auto hidden dark:block drop-shadow" />
            </a>
        </div>
    <ul class="mt-6">
        <li class="relative px-6 py-3">
        <span
            class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
            aria-hidden="true"
        ></span>
        <a
            class="inline-flex items-center w-full text-sm font-semibold text-gray-800 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 dark:text-gray-100"
            href="{{ url('/') }}"
        >
            <svg
            class="w-5 h-5"
            aria-hidden="true"
            fill="none"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewBox="0 0 24 24"
            stroke="currentColor"
            >
            <path
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
            ></path>
            </svg>
            <span class="ml-4">Dashboard</span>
        </a>
        </li>
    </ul>

    <ul>
        @auth
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('produk.index') }}"
        >
            <svg
            class="w-5 h-5"
            aria-hidden="true"
            fill="none"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewBox="0 0 24 24"
            stroke="currentColor"
            >
            <path
                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
            ></path>
            </svg>
            <span class="ml-4">Produk</span>
        </a>
        </li>
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('kategori.index') }}"
        >
            <svg
            class="w-5 h-5"
            aria-hidden="true"
            fill="none"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewBox="0 0 24 24"
            stroke="currentColor"
            >
            <path
                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
            ></path>
            </svg>
            <span class="ml-4">Kategori</span>
        </a>
        </li>
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('pembayaran.index') }}"
        >
            <svg
            class="w-5 h-5"
            aria-hidden="true"
            fill="none"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewBox="0 0 24 24"
            stroke="currentColor"
            >
            <path
                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
            ></path>
            </svg>
            <span class="ml-4">Pembayaran</span>
        </a>
        </li>
        @if (Route::has('pesanan.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('pesanan.index') }}"
        >
            <svg
            class="w-5 h-5"
            aria-hidden="true"
            fill="none"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewBox="0 0 24 24"
            stroke="currentColor"
            >
            <path d="M3 7h18M3 12h18M3 17h18"></path>
            </svg>
            <span class="ml-4">Pesanan</span>
        </a>
        </li>
        @endif
        {{-- Kelola Atribut (desktop) --}}
        @if (Route::has('material.index'))
        <li class="relative px-6 py-3">
            <button
                class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
                @click="toggleAtributMenu"
                aria-haspopup="true"
            >
                <span class="inline-flex items-center">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="ml-4">Kelola Atribut</span>
                </span>
                <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
            <template x-if="isAtributMenuOpen">
                <ul
                    x-transition:enter="transition-all ease-in-out duration-300"
                    x-transition:enter-start="opacity-25 max-h-0"
                    x-transition:enter-end="opacity-100 max-h-xl"
                    x-transition:leave="transition-all ease-in-out duration-300"
                    x-transition:leave-start="opacity-100 max-h-xl"
                    x-transition:leave-end="opacity-0 max-h-0"
                    class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900"
                    aria-label="submenu"
                >
                    <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('material.index') }}">Material</a></li>
                    @if (Route::has('lengan.index'))
                    <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('lengan.index') }}">Panjang Lengan</a></li>
                    @endif
                    @if (Route::has('collar.index'))
                    <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('collar.index') }}">Collar/Kerah</a></li>
                    @endif
                    <!-- @if (Route::has('jenis-ukuran.index'))
                    <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('jenis-ukuran.index') }}">Jenis Ukuran</a></li>
                    @endif -->
                    @if (Route::has('ukuran-detail.index'))
                    <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('ukuran-detail.index') }}">Ukuran Detail</a></li>
                    @endif
                    @if (Route::has('warna.index'))
                    <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('warna.index') }}">Warna</a></li>
                    @endif
                </ul>
            </template>
        </li>
        @endif
        @if (Route::has('custom.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('custom.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M12 8c-1.657 0-3 1.343-3 3v6h6v-6c0-1.657-1.343-3-3-3z"/>
                <path d="M6 19h12"/>
            </svg>
            <span class="ml-4">Custom Order</span>
        </a>
        </li>
        @endif
        @if (Route::has('pelanggan.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('pelanggan.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M5.121 17.804A7 7 0 0112 15a7 7 0 016.879 2.804"/>
                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="ml-4">Pelanggan</span>
        </a>
        </li>
        @endif
        @if (Route::has('diskon.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('diskon.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M19 9l-7 7M6 7h.01M17 17h.01"/>
            </svg>
            <span class="ml-4">Diskon & Promo</span>
        </a>
        </li>
        @endif
        @if (Route::has('chat.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('chat.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M8 10h8M8 14h5"/>
                <path d="M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-3-.46L3 21l1.46-6A7.8 7.8 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <span class="ml-4">Chat</span>
        </a>
        </li>
        @endif
        @if (Route::has('laporan.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('laporan.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M9 17v-6M13 17V7M17 17v-4"/>
                <path d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
            </svg>
            <span class="ml-4">Laporan</span>
        </a>
        </li>
        @endif
        @if (Route::has('users.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('users.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M16 11c1.657 0 3-1.343 3-3S17.657 5 16 5s-3 1.343-3 3 1.343 3 3 3z"/>
                <path d="M3 20a6 6 0 0112 0"/>
            </svg>
            <span class="ml-4">User</span>
        </a>
        </li>
        @endif
        <!-- @if (Route::has('pengaturan.index'))
        <li class="relative px-6 py-3">
        <a
            class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
            href="{{ route('pengaturan.index') }}"
        >
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M10.325 4.317l.675-1.842a1 1 0 011.999 0l.675 1.842a1 1 0 00.76.63l1.957.285a1 1 0 01.554 1.706l-1.416 1.38a1 1 0 00-.287.885l.334 1.948a1 1 0 01-1.451 1.054l-1.75-.92a1 1 0 00-.931 0l-1.75.92a1 1 0 01-1.45-1.054l.333-1.948a1 1 0 00-.287-.885L7.05 7.938a1 1 0 01.553-1.706l1.958-.285a1 1 0 00.764-.63z"/>
                <path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="ml-4">Pengaturan</span>
        </a>
        </li>
        @endif
        @endauth -->
        <!-- <li class="relative px-6 py-3">
            <button
                class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
                @click="togglePagesMenu"
                aria-haspopup="true"
            >
                <span class="inline-flex items-center">
                <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                    d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"
                    ></path>
                </svg>
                <span class="ml-4">Pages</span>
                </span>
                <svg
                class="w-4 h-4"
                aria-hidden="true"
                fill="currentColor"
                viewBox="0 0 20 20"
                >
                <path
                    fill-rule="evenodd"
                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                    clip-rule="evenodd"
                ></path>
                </svg>
            </button>
            <template x-if="isPagesMenuOpen">
                <ul
                x-transition:enter="transition-all ease-in-out duration-300"
                x-transition:enter-start="opacity-25 max-h-0"
                x-transition:enter-end="opacity-100 max-h-xl"
                x-transition:leave="transition-all ease-in-out duration-300"
                x-transition:leave-start="opacity-100 max-h-xl"
                x-transition:leave-end="opacity-0 max-h-0"
                class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900"
                aria-label="submenu"
                >
                <li
                    class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
                >
                    <a class="w-full" href="#">Login</a>
                </li>
                </ul>
            </template>
        </li> -->
    </ul>
    </div>
</aside>
<div
    x-show="isSideMenuOpen"
    x-transition:enter="transition ease-in-out duration-150"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in-out duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-10 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center"
></div>
<aside
    class="fixed inset-y-0 z-20 flex-shrink-0 w-64 mt-16 overflow-y-auto bg-white dark:bg-gray-800 md:hidden"
    x-show="isSideMenuOpen"
    x-transition:enter="transition ease-in-out duration-150"
    x-transition:enter-start="opacity-0 transform -translate-x-20"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in-out duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0 transform -translate-x-20"
    @click.away="closeSideMenu"
    @keydown.escape="closeSideMenu"
>
    {{-- Kode sidebar mobile (isinya sama dengan desktop) --}}
    <div class="py-4 text-gray-500 dark:text-gray-400">
        <div class="flex justify-center pt-14 pb-10">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center p-2 rounded-lg transition-transform duration-300 hover:scale-105">
                <!-- Light mode logo -->
                <img src="/asset/LOGO-HITAM.png" alt="Slemn2a Logo" class="h-12 w-auto dark:hidden drop-shadow" />
                <!-- Dark mode logo (white version) -->
                <img src="/asset/LOGO-PUTIH.png" alt="Slemn2a Logo" class="h-12 w-auto hidden dark:block drop-shadow" />
            </a>
        </div>
        <ul class="mt-6">
            <li class="relative px-6 py-3">
            <span
                class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                aria-hidden="true"
            ></span>
            <a
                class="inline-flex items-center w-full text-sm font-semibold text-gray-800 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 dark:text-gray-100"
                href="{{ url('/') }}"
            >
                <svg
                class="w-5 h-5"
                aria-hidden="true"
                fill="none"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                viewBox="0 0 24 24"
                stroke="currentColor"
                >
                <path
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                ></path>
                </svg>
                <span class="ml-4">Dashboard</span>
            </a>
            </li>
        </ul>
        <ul>
            @auth
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('produk.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span class="ml-4">Produk</span>
            </a>
            </li>
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('kategori.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <span class="ml-4">Kategori</span>
            </a>
            </li>
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('pembayaran.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                <span class="ml-4">Pembayaran</span>
            </a>
            </li>
            @if (Route::has('pesanan.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('pesanan.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 7h18M3 12h18M3 17h18"></path></svg>
                <span class="ml-4">Pesanan</span>
            </a>
            </li>
            @endif
            @if (Route::has('custom.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('custom.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 8c-1.657 0-3 1.343-3 3v6h6v-6c0-1.657-1.343-3-3-3z"/><path d="M6 19h12"/></svg>
                <span class="ml-4">Custom Order</span>
            </a>
            </li>
            @endif
            @if (Route::has('pelanggan.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('pelanggan.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M5.121 17.804A7 7 0 0112 15a7 7 0 016.879 2.804"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="ml-4">Pelanggan</span>
            </a>
            </li>
            @endif
            @if (Route::has('diskon.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('diskon.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 9l-7 7M6 7h.01M17 17h.01"/></svg>
                <span class="ml-4">Diskon & Promo</span>
            </a>
            </li>
            @endif
            {{-- Kelola Atribut (mobile) --}}
            @if (Route::has('material.index'))
            <li class="relative px-6 py-3">
                <button
                    class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
                    @click="toggleAtributMenu"
                    aria-haspopup="true"
                >
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <span class="ml-4">Kelola Atribut</span>
                    </span>
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
                <template x-if="isAtributMenuOpen">
                    <ul
                        x-transition:enter="transition-all ease-in-out duration-300"
                        x-transition:enter-start="opacity-25 max-h-0"
                        x-transition:enter-end="opacity-100 max-h-xl"
                        x-transition:leave="transition-all ease-in-out duration-300"
                        x-transition:leave-start="opacity-100 max-h-xl"
                        x-transition:leave-end="opacity-0 max-h-0"
                        class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('material.index') }}">Material</a></li>
                        @if (Route::has('lengan.index'))
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('lengan.index') }}">Panjang Lengan</a></li>
                        @endif
                        @if (Route::has('collar.index'))
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('collar.index') }}">Collar/Kerah</a></li>
                        @endif
                        @if (Route::has('jenis-ukuran.index'))
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('jenis-ukuran.index') }}">Jenis Ukuran</a></li>
                        @endif
                        @if (Route::has('ukuran-detail.index'))
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('ukuran-detail.index') }}">Ukuran Detail</a></li>
                        @endif
                        @if (Route::has('warna.index'))
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"><a class="w-full" href="{{ route('warna.index') }}">Warna</a></li>
                        @endif
                    </ul>
                </template>
            </li>
            @endif
            @if (Route::has('chat.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('chat.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M8 10h8M8 14h5"/><path d="M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-3-.46L3 21l1.46-6A7.8 7.8 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span class="ml-4">Chat</span>
            </a>
            </li>
            @endif
            @if (Route::has('laporan.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('laporan.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 17v-6M13 17V7M17 17v-4"/><path d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                <span class="ml-4">Laporan</span>
            </a>
            </li>
            @endif
            @if (Route::has('users.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('users.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M16 11c1.657 0 3-1.343 3-3S17.657 5 16 5s-3 1.343-3 3 1.343 3 3 3z"/><path d="M3 20a6 6 0 0112 0"/></svg>
                <span class="ml-4">User</span>
            </a>
            </li>
            @endif
            @if (Route::has('pengaturan.index'))
            <li class="relative px-6 py-3">
            <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('pengaturan.index') }}">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor"><path d="M10.325 4.317l.675-1.842a1 1 0 011.999 0l.675 1.842a1 1 0 00.76.63l1.957.285a1 1 0 01.554 1.706l-1.416 1.38a1 1 0 00-.287.885l.334 1.948a1 1 0 01-1.451 1.054l-1.75-.92a1 1 0 00-.931 0l-1.75.92a1 1 0 01-1.45-1.054l.333-1.948a1 1 0 00-.287-.885L7.05 7.938a1 1 0 01.553-1.706l1.958-.285a1 1 0 00.764-.63z"/><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="ml-4">Pengaturan</span>
            </a>
            </li>
            @endif
            @endauth
        </ul>
    </div>
</aside>
