<x-layouts.app title="Tambah Barang Warkop">
    <div class="mx-auto max-w-2xl">
        {{-- Header halaman --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-stone-500">
                    {{ auth()->user()->shop_name }}
                </p>
                <h1 class="mt-0.5 text-xl font-semibold tracking-tight text-stone-900 sm:text-2xl">
                    Tambah Barang
                </h1>
                <p class="mt-1 text-sm text-stone-500">
                    Catat item baru beserta stok awal dan batas minimum restock.
                </p>
            </div>

            <a href="{{ route('items.index') }}"
                class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                Kembali ke Daftar
            </a>
        </div>

        {{-- Kartu form --}}
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-2xs sm:p-6">
            <form action="{{ route('items.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700">Nama Barang</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                        placeholder="Contoh: Kopi Kapal Api, Susu Kental Manis"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-stone-900 focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unit" class="block text-sm font-medium text-stone-700">Satuan</label>
                    <input id="unit" name="unit" type="text" value="{{ old('unit') }}"
                        placeholder="bungkus, pcs, kg, tabung" required
                        class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-stone-900 focus:outline-none">
                    <p class="mt-1 text-xs text-stone-500">
                        Gunakan satuan konsisten agar angka mutasi mudah dibaca.
                    </p>
                    @error('unit')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="current_stock" class="block text-sm font-medium text-stone-700">Stok Saat
                            Ini</label>
                        <input id="current_stock" name="current_stock" type="number" step="0.01" min="0"
                            value="{{ old('current_stock', 0) }}" required
                            class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                        @error('current_stock')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="min_stock" class="block text-sm font-medium text-stone-700">Batas Minimum
                            Stok</label>
                        <input id="min_stock" name="min_stock" type="number" step="0.01" min="0"
                            value="{{ old('min_stock', 0) }}" required
                            class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                        @error('min_stock')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div
                    class="flex flex-col-reverse gap-2.5 border-t border-stone-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('items.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800">
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
