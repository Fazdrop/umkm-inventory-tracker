<x-layouts.app title="Edit Barang Warkop">
    <div class="mx-auto max-w-xl rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-semibold text-stone-900">Edit Barang — {{ auth()->user()->shop_name }}</h1>

        <form action="{{ route('items.update', $item) }}" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700">Nama Barang</label>
                <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" required
                    class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="unit" class="block text-sm font-medium text-stone-700">Satuan</label>
                <input id="unit" name="unit" type="text" value="{{ old('unit', $item->unit) }}" required
                    class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                @error('unit')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="current_stock" class="block text-sm font-medium text-stone-700">Stok Saat Ini</label>
                    <input id="current_stock" name="current_stock" type="number" step="0.01" min="0"
                        value="{{ old('current_stock', $item->current_stock) }}" required
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                    @error('current_stock')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_stock" class="block text-sm font-medium text-stone-700">Batas Minimum Stok</label>
                    <input id="min_stock" name="min_stock" type="number" step="0.01" min="0"
                        value="{{ old('min_stock', $item->min_stock) }}" required
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                    @error('min_stock')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800">
                    Update Barang
                </button>
                <a href="{{ route('items.index') }}"
                    class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
