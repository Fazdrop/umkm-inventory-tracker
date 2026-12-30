<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    //
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'shop_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'shop_name' => $validated['shop_name'],
            'email' => $validated['email'],
            'password' => ($validated['password']),
        ]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('items.index')
            ->with('success', 'Akun owner dan toko berhasil dibuat.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function Login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()
            ->intended(route('items.index'))
            ->with('success', 'Berhasil login.');
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout.');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Gagal login dengan Google.']);
        }
        $googleEmail = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        if (!$googleId || !$googleEmail) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Google tidak memiliki email atau ID yang valid.',
                ]);
        }
        $isNewUser = false;
        $user = DB::transaction(function () use ($googleUser, $googleId, $googleEmail, &$isNewUser): User {
            // 1. Prioritas utama: sudah pernah terhubung dengan google_id
            $user = User::where('google_id', $googleId)->lockForUpdate()->first();
            if ($user) {
                $user->update([
                    'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                ]);

                return $user;
            }

            // 2. Tautkan ke akun lama jika email cocok (menghindari duplikasi toko)
            $user = User::where('email', $googleEmail)->lockForUpdate()->first();
            if ($user) {
                $user->update([
                    'google_id' => $googleId,
                    'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);

                return $user;
            }

            // 3. User baru: buat akun owner + toko default (1 owner = 1 toko)
            $isNewUser = true;
            $displayName = trim((string) ($googleUser->getName() ?: Str::before($googleEmail, '@')));

            return User::create([
                'name' => $displayName !== '' ? $displayName : 'Owner Warkop',
                'shop_name' => 'Warkop ' . ($displayName !== '' ? $displayName : 'Baru'),
                'email' => $googleEmail,
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar(),
                'password' => null,
                'email_verified_at' => now(),
            ]);
        });

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        if ($isNewUser) {
            return redirect()->route('items.index')->with(
                'status',
                'Akun Google berhasil terhubung. Nama toko awal dibuat otomatis—kamu bisa menyesuaikannya nanti.'
            );
        }

        return redirect()->intended(route('items.index'));
    }
}
