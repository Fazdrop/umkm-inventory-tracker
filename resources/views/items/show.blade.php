<x-layouts.app :title="'Detail & Mutasi — ' . $item->name">
    @php
        $movements = $item->stockMovements()->latest('moved_at')->latest('id')->get();
        $isLow = $item->current_stock <= $item->min_stock;
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-stone-500">
                {{ auth()->user()->shop_name }}
            </p>
            <h1 class="text-2xl font-semibold text-stone-900">{{ $item->name }}</h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('items.edit', $item) }}"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Edit Barang
            </a>
            <a href="{{ route('items.index') }}"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Kembali ke Daftar
            </a>
        </div>
    </div>

    {{-- Ringkasan stok --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase text-stone-500">Stok Saat Ini</p>
            <p class="mt-1 text-2xl font-semibold text-stone-900">
                {{ $item->current_stock }} <span class="text-sm font-normal text-stone-500">{{ $item->unit }}</span>
            </p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase text-stone-500">Batas Minimum</p>
            <p class="mt-1 text-2xl font-semibold text-stone-900">
                {{ $item->min_stock }} <span class="text-sm font-normal text-stone-500">{{ $item->unit }}</span>
            </p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase text-stone-500">Status Stok</p>
            <div class="mt-2">
                @if ($isLow)
                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">
                        Stok Menipis
                    </span>
                @else
                    <span
                        class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800">
                        Aman
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Form catat mutasi --}}
        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-1">
            <h2 class="text-base font-semibold text-stone-900">Catat Mutasi Stok</h2>
            <p class="mt-1 text-xs text-stone-500">
                Stok akan diperbarui otomatis dan tercatat di riwayat.
            </p>

            <form action="{{ route('items.movements.store', $item) }}" method="POST" class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="type" class="block text-sm font-medium text-stone-700">Jenis Mutasi</label>
                    <select id="type" name="type" required
                        class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                        <option value="in" @selected(old('type', 'in') === 'in')>Masuk (Kulakan / Restock)</option>
                        <option value="out" @selected(old('type') === 'out')>Keluar (Terpakai / Terjual)</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-stone-700">
                        Jumlah ({{ $item->unit }})
                    </label>
                    <input id="quantity" name="quantity" type="number" step="0.01" min="0.01"
                        value="{{ old('quantity') }}" required
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                    @error('quantity')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="moved_at" class="block text-sm font-medium text-stone-700">
                        Waktu Transaksi <span class="text-stone-400">(opsional)</span>
                    </label>
                    <input id="moved_at" name="moved_at" type="datetime-local" value="{{ old('moved_at') }}"
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                    @error('moved_at')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="note" class="block text-sm font-medium text-stone-700">
                        Catatan <span class="text-stone-400">(opsional)</span>
                    </label>
                    <input id="note" name="note" type="text" value="{{ old('note') }}"
                        placeholder="Contoh: Kulakan pagi / Shift malam"
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                    @error('note')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800">
                    Simpan Mutasi
                </button>
            </form>
        </div>

        {{-- Riwayat mutasi --}}
        <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-stone-200 px-6 py-4">
                <h2 class="text-base font-semibold text-stone-900">Riwayat Mutasi Stok</h2>
            </div>

            @if ($movements->isEmpty())
                <div class="p-6 text-sm text-stone-500">
                    Belum ada mutasi stok untuk barang ini.
                </div>
            @else
                <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                    <thead class="bg-stone-50 text-xs font-medium uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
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
                                    {{ $item->unit }}
                                </td>
                                <td class="px-4 py-3 text-stone-600">
                                    {{ $movement->note ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-layouts.app>
