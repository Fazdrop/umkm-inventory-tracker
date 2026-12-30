<x-layouts.app title="Riwayat Mutasi Stok">
    {{-- Header halaman --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-stone-900 sm:text-2xl">
                Riwayat Mutasi Stok
            </h1>
            <p class="mt-1 text-sm text-stone-500">
                Seluruh catatan masuk &amp; keluar untuk toko {{ auth()->user()->shop_name }}.
            </p>
        </div>

        <a href="{{ route('items.index') }}"
            class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
            Kembali ke Daftar Barang
        </a>
    </div>

    {{-- Bento Metric Strip --}}
    <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-2xs">
            <p class="text-xs font-medium uppercase tracking-wide text-stone-500">
                Total Transaksi (Filter Aktif)
            </p>
            <p class="mt-1.5 text-2xl font-semibold text-stone-900">
                {{ $summary?->total_count ?? 0 }}
            </p>
            <p class="mt-1 text-xs text-stone-500">Sesuai filter yang dipilih</p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-2xs">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">
                Total Masuk (in)
            </p>
            <p class="mt-1.5 text-2xl font-semibold text-emerald-700">
                +{{ number_format((float) ($summary?->total_in ?? 0), 2) }}
            </p>
            <p class="mt-1 text-xs text-stone-500">{{ $summary?->count_in ?? 0 }} transaksi</p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-2xs">
            <p class="text-xs font-medium uppercase tracking-wide text-rose-700">
                Total Keluar (out)
            </p>
            <p class="mt-1.5 text-2xl font-semibold text-rose-700">
                -{{ number_format((float) ($summary?->total_out ?? 0), 2) }}
            </p>
            <p class="mt-1 text-xs text-stone-500">{{ $summary?->count_out ?? 0 }} transaksi</p>
        </div>
    </div>

    {{-- Form filter --}}
    <form method="GET" action="{{ route('movements.index') }}"
        class="mb-5 grid grid-cols-1 gap-3 rounded-xl border border-stone-200 bg-white p-4 shadow-2xs sm:grid-cols-2 lg:flex lg:items-end">
        <div class="min-w-[180px]">
            <label for="type" class="block text-xs font-medium uppercase tracking-wide text-stone-500">Jenis</label>
            <select id="type" name="type"
                class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                <option value="">Semua Jenis</option>
                <option value="in" @selected($selectedType === 'in')>Masuk (in)</option>
                <option value="out" @selected($selectedType === 'out')>Keluar (out)</option>
            </select>
        </div>

        <div class="min-w-[220px] flex-1">
            <label for="item_id"
                class="block text-xs font-medium uppercase tracking-wide text-stone-500">Barang</label>
            <select id="item_id" name="item_id"
                class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                <option value="">Semua Barang</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" @selected($selectedItemId === $item->id)>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
            <button type="submit"
                class="flex-1 rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800 lg:flex-none">
                Filter
            </button>
            @if ($selectedType !== '' || $selectedItemId !== null)
                <a href="{{ route('movements.index') }}"
                    class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Daftar / tabel riwayat --}}
    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-2xs">
        @if ($movements->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-stone-800">
                    Belum ada mutasi stok yang cocok dengan filter ini.
                </p>
                <p class="mt-1 text-xs text-stone-500">
                    Coba reset filter atau catat mutasi baru dari halaman detail barang.
                </p>
            </div>
        @else
            {{-- Mode kartu di HP (< md) --}}
            <div class="divide-y divide-stone-200 md:hidden">
                @foreach ($movements as $movement)
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2">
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
                            <span class="text-xs text-stone-500">
                                {{ $movement->moved_at?->format('d M Y H:i') ?? '-' }}
                            </span>
                        </div>

                        <a href="{{ route('items.show', $movement->item) }}"
                            class="mt-2 block text-sm font-semibold text-stone-900 hover:underline">
                            {{ $movement->item->name }}
                        </a>

                        <p class="mt-1 text-sm font-medium text-stone-900">
                            {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                            {{ $movement->item->unit }}
                        </p>

                        <p class="mt-0.5 text-xs text-stone-600">
                            {{ $movement->note ?: 'Tanpa catatan' }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Mode tabel di tablet & desktop (>= md) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                    <thead class="bg-stone-50 text-xs font-medium uppercase tracking-wider text-stone-500">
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
                            <tr class="transition hover:bg-stone-50/80">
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
            </div>

            <div class="border-t border-stone-200 px-4 py-3">
                {{ $movements->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
