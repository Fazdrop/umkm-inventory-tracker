<x-layouts.app title="Riwayat Mutasi Stok">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Riwayat Mutasi Stok</h1>
            <p class="text-sm text-stone-500">
                Seluruh catatan masuk &amp; keluar untuk toko {{ auth()->user()->shop_name }}.
            </p>
        </div>

        <a href="{{ route('items.index') }}"
            class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
            Kembali ke Daftar Barang
        </a>
    </div>

    {{-- Form filter --}}
    <form method="GET" action="{{ route('movements.index') }}"
        class="mb-6 flex flex-wrap items-end gap-3 rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
        <div>
            <label for="type" class="block text-xs font-medium uppercase text-stone-500">Jenis</label>
            <select id="type" name="type"
                class="mt-1 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                <option value="">Semua Jenis</option>
                <option value="in" @selected($selectedType === 'in')>Masuk (in)</option>
                <option value="out" @selected($selectedType === 'out')>Keluar (out)</option>
            </select>
        </div>

        <div>
            <label for="item_id" class="block text-xs font-medium uppercase text-stone-500">Barang</label>
            <select id="item_id" name="item_id"
                class="mt-1 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                <option value="">Semua Barang</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" @selected($selectedItemId === $item->id)>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800">
                Filter
            </button>
            <a href="{{ route('movements.index') }}"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Reset
            </a>
        </div>
    </form>

    {{-- resources/views/movements/index.blade.php --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase text-stone-500">Total Transaksi (Filter Aktif)</p>
            <p class="mt-1 text-2xl font-semibold text-stone-900">
                {{ $summary?->total_count ?? 0 }}
            </p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase text-emerald-700">Total Masuk (in)</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-800">
                +{{ number_format((float) ($summary?->total_in ?? 0), 2) }}
            </p>
            <p class="mt-0.5 text-xs text-stone-500">{{ $summary?->count_in ?? 0 }} transaksi</p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase text-rose-700">Total Keluar (out)</p>
            <p class="mt-1 text-2xl font-semibold text-rose-800">
                -{{ number_format((float) ($summary?->total_out ?? 0), 2) }}
            </p>
            <p class="mt-0.5 text-xs text-stone-500">{{ $summary?->count_out ?? 0 }} transaksi</p>
        </div>
    </div>

    {{-- Tabel riwayat --}}
    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        @if ($movements->isEmpty())
            <div class="p-6 text-sm text-stone-500">
                Belum ada mutasi stok yang cocok dengan filter ini.
            </div>
        @else
            <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                <thead class="bg-stone-50 text-xs font-medium uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Barang</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($movements as $movement)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 text-stone-600">
                                {{ $movement->moved_at?->format('d M Y H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 font-medium text-stone-900">
                                <a href="{{ route('items.show', $movement->item) }}" class="hover:underline">
                                    {{ $movement->item->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                @if ($movement->type === 'in')
                                    <span
                                        class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                        Masuk
                                    </span>
                                @else
                                    <span
                                        class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-medium text-rose-800">
                                        Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-stone-900">
                                {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                                {{ $movement->item->unit }}
                            </td>
                            <td class="px-4 py-3 text-stone-600">
                                {{ $movement->note ?: '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t border-stone-200 px-4 py-3">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
