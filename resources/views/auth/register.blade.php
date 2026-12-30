<x-layouts.app title="Daftar Owner Warkop">
    <div class="mx-auto max-w-5xl">
        <div class="grid overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xs lg:grid-cols-12">
            {{-- Panel kiri: konteks produk (desktop) --}}
            <div class="hidden flex-col justify-between bg-stone-900 p-8 text-white lg:col-span-5 lg:flex">
                <div>
                    <span
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-sm font-semibold">
                        WI
                    </span>
                    <h2 class="mt-6 text-2xl font-semibold tracking-tight">
                        Mulai catat stok warkop dari hari pertama.
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-stone-300">
                        Daftarkan akun owner dan nama toko untuk mengelola barang, mutasi masuk/keluar, serta batas
                        minimum restock.
                    </p>
                </div>

                <div class="space-y-2.5 border-t border-white/10 pt-6 text-xs text-stone-300">
                    <div class="flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <span>1 owner = 1 toko (data terisolasi)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <span>Bisa lanjut masuk cepat via Google</span>
                    </div>
                </div>
            </div>

            {{-- Panel kanan: form register --}}
            <div class="p-6 sm:p-8 lg:col-span-7">
                <div class="mx-auto max-w-md">
                    <h1 class="text-xl font-semibold tracking-tight text-stone-900 sm:text-2xl">
                        Daftar Akun Owner
                    </h1>
                    <p class="mt-1 text-sm text-stone-500">
                        Buat akun dan daftarkan nama warkop kamu.
                    </p>

                    <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-stone-700">Nama Owner</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                autofocus
                                class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="shop_name" class="block text-sm font-medium text-stone-700">
                                Nama Warkop / Toko
                            </label>
                            <input id="shop_name" name="shop_name" type="text" value="{{ old('shop_name') }}"
                                required
                                class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                            @error('shop_name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                            <div class="relative mt-1.5">
                                <input id="password" name="password" :type="show ? 'text' : 'password'" required
                                    class="w-full rounded-lg border border-stone-300 py-2 pl-3 pr-10 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">

                                <button type="button" @click="show = !show" :aria-pressed="show.toString()"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-500 hover:text-stone-900 focus:outline-none">
                                    {{-- Ikon eye (saat password tersembunyi) --}}
                                    <svg x-show="!show" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>

                                    {{-- Ikon eye-slash (saat password terlihat) --}}
                                    <svg x-show="show" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>

                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password_confirmation" class="block text-sm font-medium text-stone-700">
                                Konfirmasi Password
                            </label>
                            <div class="relative mt-1.5">
                                <input id="password_confirmation" name="password_confirmation"
                                    :type="show ? 'text' : 'password'" required
                                    class="w-full rounded-lg border border-stone-300 py-2 pl-3 pr-10 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">

                                <button type="button" @click="show = !show" :aria-pressed="show.toString()"
                                    :aria-label="show ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-500 hover:text-stone-900 focus:outline-none">
                                    {{-- Ikon eye (saat password tersembunyi) --}}
                                    <svg x-show="!show" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>

                                    {{-- Ikon eye-slash (saat password terlihat) --}}
                                    <svg x-show="show" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>

                            @error('password_confirmation')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="cursor-pointer w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">
                            Daftar
                        </button>
                    </form>

                    <div class="mt-6">
                        <div class="relative flex items-center">
                            <div class="flex-grow border-t border-stone-200"></div>
                            <span class="mx-3 shrink text-xs text-stone-400">atau</span>
                            <div class="flex-grow border-t border-stone-200"></div>
                        </div>

                        <a href="{{ route('auth.google') }}"
                            class="mt-4 flex w-full items-center justify-center gap-2.5 rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-50 focus:border-stone-900 focus:outline-none">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4"
                                    d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.5-1.14 2.77-2.4 3.62v3.01h3.88c2.27-2.09 3.54-5.17 3.54-9.77Z" />
                                <path fill="#34A853"
                                    d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.01c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.26v3.1C3.23 21.31 7.31 24 12 24Z" />
                                <path fill="#FBBC05"
                                    d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28V6.62H1.26A11.98 11.98 0 0 0 0 12c0 1.94.46 3.77 1.26 5.38l4.02-3.1Z" />
                                <path fill="#EA4335"
                                    d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.23 2.69 1.26 6.62l4.02 3.1c.95-2.85 3.6-4.97 6.72-4.97Z" />
                            </svg>
                            <span>Daftar dengan Google</span>
                        </a>
                    </div>

                    <p class="mt-6 text-center text-sm text-stone-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-medium text-stone-900 underline">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
