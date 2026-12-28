<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Masuk dan keluar aplikasi.
 */
class LoginController extends Controller
{
    /**
     * Tampilkan form masuk.
     */
    public function create(): View
    {
        return view('login');
    }

    /**
     * Periksa email dan kata sandi, lalu mulai sesi.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'email' => 'Format email tidak valid.',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('catalog'));
    }

    /**
     * Akhiri sesi.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
