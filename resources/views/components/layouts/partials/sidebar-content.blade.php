<div class="flex h-full flex-col justify-between">
    <div>
        {{-- Brand & tombol tutup di mobile --}}
        <div class="flex h-16 items-center justify-between border-b border-stone-200 px-4">
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-stone-900">
                    {{ auth()->user()->shop_name }}
                </p>
                <p class="truncate text-xs text-stone-500">
                    Mode Multi-Toko
                </p>
            </div>

            <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu navigasi"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-stone-500 hover:bg-stone-100 hover:text-stone-900 lg:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigasi --}}
        <nav class="space-y-1 p-3" aria-label="Sidebar">
            <a href="{{ route('items.index') }}" @click="sidebarOpen = false"
                class="{{ request()->routeIs('items.*') ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-900' }} flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
                <span>Daftar Barang</span>
            </a>

            @if (\Illuminate\Support\Facades\Route::has('movements.index'))
                <a href="{{ route('movements.index') }}" @click="sidebarOpen = false"
                    class="{{ request()->routeIs('movements.*') ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-900' }} flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                    <span>Riwayat Mutasi</span>
                </a>
            @endif
        </nav>
    </div>

    {{-- Footer profil & logout --}}
    <div class="border-t border-stone-200 p-3">
        <div class="mb-2.5 flex items-center gap-2.5 px-2">
            @if (auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer"
                    class="h-8 w-8 shrink-0 rounded-full border border-stone-200 object-cover">
            @endif
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-stone-900">{{ auth()->user()->name }}</p>
                <p class="truncate text-[11px] text-stone-500">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="cursor-pointer flex w-full items-center justify-center rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs font-medium text-stone-700 transition hover:bg-stone-50">
                Logout
            </button>
        </form>
    </div>
</div>
