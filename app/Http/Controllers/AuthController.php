<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\LiteracyAssessment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $guestSessionId = $request->session()->getId();

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();
        $this->claimGuestAssessments($request->user(), $guestSessionId);

        return redirect()->intended(route('home'))
            ->with('status', 'Selamat datang kembali! Akun investor Anda aktif.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $guestSessionId = $request->session()->getId();

        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->claimGuestAssessments($user, $guestSessionId);

        return redirect()->route('home')
            ->with('status', 'Akun berhasil dibuat. Blueprint & Habit Tracker kini dapat disimpan permanen.');
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        $guestSessionId = $request->session()->getId();
        $demoUser = User::where('email', 'juri@thecompounding.id')->first();

        if (! $demoUser) {
            return back()->withErrors(['email' => 'Akun demo juri belum tersedia. Jalankan seeder terlebih dahulu.']);
        }

        Auth::login($demoUser);
        $request->session()->regenerate();
        $this->claimGuestAssessments($demoUser, $guestSessionId);

        return redirect()->route('home')
            ->with('status', 'Masuk sebagai Akun Demo Dewan Juri (data blueprint & log kebiasaan 6 bulan termuat).');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('status', 'Anda telah keluar dengan aman.');
    }

    private function claimGuestAssessments(User $user, string $guestSessionId): void
    {
        LiteracyAssessment::query()
            ->whereNull('user_id')
            ->where('session_key', $guestSessionId)
            ->update([
                'user_id' => $user->id,
                'session_key' => null,
            ]);
    }
}
