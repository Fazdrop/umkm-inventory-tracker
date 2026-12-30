<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Warkop Inventory' }}</title>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false"
    class="min-h-screen bg-stone-100 text-stone-900 antialiased tabular-nums">

    @auth
        {{-- Overlay drawer sidebar untuk mobile / tablet --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true"
            aria-label="Navigasi utama">
            <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
                class="fixed inset-0 bg-stone-950/50 backdrop-blur-[1px]"></div>

            <aside x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative flex h-full w-72 max-w-[82vw] flex-col border-r border-stone-200 bg-white">
                @include('components.layouts.partials.sidebar-content')
            </aside>
        </div>

        {{-- Sidebar tetap untuk desktop --}}
        <aside
            class="hidden lg:fixed lg:inset-y-0 lg:z-30 lg:flex lg:w-64 lg:flex-col lg:border-r lg:border-stone-200 lg:bg-white">
            @include('components.layouts.partials.sidebar-content')
        </aside>
    @endauth

    <div class="{{ auth()->check() ? 'flex min-h-screen flex-col lg:pl-64' : 'flex min-h-screen flex-col' }}">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 border-b border-stone-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    @auth
                        <button type="button" @click="sidebarOpen = true" :aria-expanded="sidebarOpen.toString()"
                            aria-label="Buka menu navigasi"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-stone-200 text-stone-700 hover:bg-stone-50 focus:outline-none lg:hidden">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                    @endauth

                    <a href="{{ auth()->check() ? route('items.index') : url('/') }}"
                        class="flex items-center gap-2.5 truncate">
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-stone-900 text-xs font-semibold text-white">
                            WI
                        </span>
                        <span class="truncate text-sm font-semibold tracking-tight text-stone-900 sm:text-base">
                            {{ $title ?? 'Warkop Inventory' }}
                        </span>
                    </a>
                </div>

                @auth
                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-medium leading-tight text-stone-900">
                                {{ auth()->user()->shop_name }}
                            </p>
                            <p class="text-xs leading-tight text-stone-500">
                                {{ auth()->user()->name }}
                            </p>
                        </div>

                        @if (auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}"
                                referrerpolicy="no-referrer"
                                class="h-8 w-8 rounded-full border border-stone-200 object-cover">
                        @else
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 bg-stone-100 text-xs font-semibold text-stone-700">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>
                @endauth
            </div>
        </header>

        {{-- Konten utama --}}
        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 sm:py-8">
            @if (session('success'))
                <div role="status"
                    class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('status'))
                <div role="status"
                    class="mb-6 rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 shadow-2xs">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>

</html>
