<x-layouts.app title="Login Owner Warkop">
    <div class="mx-auto max-w-md rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-semibold text-stone-900">Login Owner</h1>
        <p class="mt-1 text-sm text-stone-500">Masuk untuk memantau stok warkop kamu.</p>

        <form action="{{ route('login') }}" method="POST" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-stone-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                <input id="password" name="password" type="password" required
                    class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-stone-900 focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                    class="rounded border-stone-300">
                Ingat saya
            </label>

            <button type="submit"
                class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-stone-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-stone-900 underline">Daftar owner</a>
        </p>
    </div>
</x-layouts.app>
