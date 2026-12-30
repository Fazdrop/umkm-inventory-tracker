<x-layouts.app title="Daftar Barang Warkop">
    {{-- Header halaman & aksi utama --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-stone-900 sm:text-2xl">
                Daftar Barang — {{ auth()->user()->shop_name }}
            </h1>
            <p class="mt-1 text-sm text-stone-500">
                Monitoring stok harian untuk toko ini.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('movements.index') }}"
                class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                Riwayat Mutasi
            </a>
            <a href="{{ route('items.create') }}"
                class="inline-flex items-center rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800">
                + Tambah Barang
            </a>
        </div>
    </div>

    {{-- Bento Metric Strip (klik untuk filter cepat) --}}
    <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <a href="{{ route('items.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
            class="{{ $filter !== 'low_stock' ? 'border-stone-900 ring-1 ring-stone-900' : 'border-stone-200 hover:border-stone-300' }} rounded-xl border bg-white p-4 shadow-2xs transition">
            <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Total Barang (Halaman Ini)</p>
            <p class="mt-1.5 text-2xl font-semibold text-stone-900">{{ $items->total() }}</p>
            <p class="mt-1 text-xs text-stone-500">Semua item terdaftar</p>
        </a>

        <a href="{{ route('items.index', array_filter(['filter' => 'low_stock', 'q' => $search !== '' ? $search : null])) }}"
            class="{{ $filter === 'low_stock' ? 'border-amber-600 ring-1 ring-amber-600' : 'border-stone-200 hover:border-amber-300' }} rounded-xl border bg-white p-4 shadow-2xs transition">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700">Stok Menipis</p>
            <p class="mt-1.5 text-2xl font-semibold text-amber-700">{{ $lowStockCount }}</p>
            <p class="mt-1 text-xs text-stone-500">Perlu restock segera</p>
        </a>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-2xs">
            <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Filter Aktif</p>
            <p class="mt-1.5 text-base font-semibold text-stone-900">
                {{ $filter === 'low_stock' ? 'Stok Menipis' : 'Semua Barang' }}
            </p>
            <p class="mt-1 truncate text-xs text-stone-500">
                {{ $search !== '' ? 'Pencarian: "' . $search . '"' : 'Tanpa kata kunci' }}
            </p>
        </div>
    </div>

    {{-- Bar pencarian & reset --}}
    <form method="GET" action="{{ route('items.index') }}"
        class="mb-4 flex flex-col gap-3 rounded-xl border border-stone-200 bg-white p-4 shadow-2xs sm:flex-row sm:items-center">
        @if ($filter === 'low_stock')
            <input type="hidden" name="filter" value="low_stock">
        @endif

        <div class="min-w-0 flex-1">
            <label for="q" class="sr-only">Cari nama barang</label>
            <input id="q" name="q" type="text" value="{{ $search }}"
                placeholder="Cari nama barang (misal: Rokok, Kopi)..."
                class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-stone-900 focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800 sm:w-auto">
                Cari
            </button>

            @if ($search !== '' || $filter === 'low_stock')
                <a href="{{ route('items.index') }}"
                    class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tabel responsif + card view ringan di HP --}}
    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-2xs">
        @if ($items->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-stone-800">
                    {{ $search !== '' || $filter === 'low_stock' ? 'Tidak ada barang yang cocok dengan filter.' : 'Belum ada barang yang tercatat untuk toko ini.' }}
                </p>
                <p class="mt-1 text-xs text-stone-500">
                    Tambahkan barang baru atau reset filter untuk melihat seluruh stok.
                </p>
                <div class="mt-4 flex justify-center gap-2">
                    @if ($search !== '' || $filter === 'low_stock')
                        <a href="{{ route('items.index') }}"
                            class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-xs font-medium text-stone-700 hover:bg-stone-50">
                            Reset Filter
                        </a>
                    @endif
                    <a href="{{ route('items.create') }}"
                        class="rounded-lg bg-stone-900 px-3.5 py-2 text-xs font-medium text-white hover:bg-stone-800">
                        + Tambah Barang
                    </a>
                </div>
            </div>
        @else
            {{-- Mode kartu untuk layar kecil (< md) --}}
            <div class="divide-y divide-stone-200 md:hidden">
                @foreach ($items as $item)
                    @php($isLow = $item->current_stock <= $item->min_stock)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-stone-900">{{ $item->name }}</p>
                                <p class="text-xs text-stone-500">Satuan: {{ $item->unit }}</p>
                            </div>
                            @if ($isLow)
                                <span
                                    class="inline-flex shrink-0 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">
                                    Stok Menipis
                                </span>
                            @else
                                <span
                                    class="inline-flex shrink-0 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                    Aman
                                </span>
                            @endif
                        </div>

                        <dl class="mt-3 grid grid-cols-2 gap-2 rounded-lg bg-stone-50 p-2.5 text-xs">
                            <div>
                                <dt class="text-stone-500">Stok Saat Ini</dt>
                                <dd class="font-semibold text-stone-900">{{ $item->current_stock }}</dd>
                            </div>
                            <div>
                                <dt class="text-stone-500">Batas Minimum</dt>
                                <dd class="font-medium text-stone-700">{{ $item->min_stock }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3 flex items-center gap-2">
                            <a href="{{ route('items.show', $item) }}"
                                class="flex-1 rounded-lg bg-stone-900 px-3 py-1.5 text-center text-xs font-medium text-white hover:bg-stone-800">
                                Mutasi
                            </a>
                            <a href="{{ route('items.edit', $item) }}"
                                class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50">
                                Edit
                            </a>
                            <form action="{{ route('items.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Hapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Mode tabel untuk tablet & desktop (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                    <thead class="sticky top-0 bg-stone-50 text-xs font-medium uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Nama Barang</th>
                            <th class="px-4 py-3">Satuan</th>
                            <th class="px-4 py-3">Stok Saat Ini</th>
                            <th class="px-4 py-3">Batas Minimum</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($items as $item)
                            @php($isLow = $item->current_stock <= $item->min_stock)
                            <tr class="transition hover:bg-stone-50/80">
                                <td class="px-4 py-3 font-medium text-stone-900">{{ $item->name }}</td>
                                <td class="px-4 py-3 text-stone-600">{{ $item->unit }}</td>
                                <td class="px-4 py-3 font-semibold text-stone-900">{{ $item->current_stock }}</td>
                                <td class="px-4 py-3 text-stone-600">{{ $item->min_stock }}</td>
                                <td class="px-4 py-3">
                                    @if ($isLow)
                                        <span
                                            class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                            Aman
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('items.edit', $item) }}"
                                            class="rounded-md border border-stone-300 px-2.5 py-1 text-xs font-medium text-stone-700 hover:bg-stone-50">
                                            Edit
                                        </a>
                                        <a href="{{ route('items.show', $item) }}"
                                            class="rounded-md border border-stone-300 px-2.5 py-1 text-xs font-medium text-stone-700 hover:bg-stone-50">
                                            Mutasi
                                        </a>
                                        <form action="{{ route('items.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Hapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded-md border border-red-200 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-stone-200 px-4 py-3">
                {{ $items->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
