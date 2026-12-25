<x-layouts.app title="Daftar Barang Warkop">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Daftar Barang — {{ auth()->user()->shop_name }}</h1>
            <p class="text-sm text-stone-500">Monitoring stok awal untuk toko ini.</p>
            <p class="mt-1 text-sm text-stone-500">
                Stok menipis:
                <span class="font-semibold text-amber-700">{{ $lowStockCount }}</span> item
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('items.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                class="rounded-lg border px-3.5 py-2 text-sm font-medium {{ $filter !== 'low_stock' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-50' }}">
                Semua Barang
            </a>
            <a href="{{ route('movements.index') }}"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Riwayat Mutasi
            </a>
            <a href="{{ route('items.index', array_filter(['filter' => 'low_stock', 'q' => $search !== '' ? $search : null])) }}"
                class="rounded-lg border px-3.5 py-2 text-sm font-medium {{ $filter === 'low_stock' ? 'border-amber-700 bg-amber-700 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-50' }}">
                Stok Menipis ({{ $lowStockCount }})
            </a>
            <a href="{{ route('items.create') }}"
                class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800">
                + Tambah Barang
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('items.index') }}"
        class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
        @if ($filter === 'low_stock')
            <input type="hidden" name="filter" value="low_stock">
        @endif

        <div class="min-w-[220px] flex-1">
            <label for="q" class="sr-only">Cari nama barang</label>
            <input id="q" name="q" type="text" value="{{ $search }}"
                placeholder="Cari nama barang (misal: Rokok, Kopi)..."
                class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
        </div>

        <button type="submit"
            class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800">
            Cari
        </button>

        @if ($search !== '' || $filter === 'low_stock')
            <a href="{{ route('items.index') }}"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Reset
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        @if ($items->isEmpty())
            <div class="p-6 text-sm text-stone-600">
                Belum ada barang yang tercatat untuk toko ini.
            </div>
        @else
            <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                <thead class="bg-stone-50 text-xs font-medium uppercase text-stone-500">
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
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $item->name }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $item->unit }}</td>
                            <td class="px-4 py-3 text-stone-900">{{ $item->current_stock }}</td>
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

            <div class="border-t border-stone-200 px-4 py-3">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
