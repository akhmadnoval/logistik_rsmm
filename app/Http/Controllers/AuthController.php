<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(array_merge($credentials, ['is_active' => true]), $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = $request->user();
            if (! $user || $user->isUnit()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'username' => 'Akun Unit / Ruangan harus masuk melalui Portal Permintaan Barang Unit.',
                ])->onlyInput('username');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah, atau akun tidak aktif.',
        ])->onlyInput('username');
    }

    /**
     * Show dedicated login form for Portal Permintaan Barang Ruangan (1 QR).
     */
    public function showPortalLogin(Request $request): View|RedirectResponse
    {
        $unitUser = Auth::guard('unit')->user();
        if ($unitUser && $unitUser->isUnit() && $unitUser->unit?->is_active) {
            return redirect()->route('ruangan.form', ['token' => $unitUser->unit->qr_token]);
        }

        return view('auth.portal-ruangan-login');
    }

    /**
     * Handle login attempt from Portal Permintaan Barang Ruangan.
     */
    public function portalLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username unit wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::guard('unit')->attempt(array_merge($credentials, ['is_active' => true]), $request->boolean('remember'))) {
            $user = Auth::guard('unit')->user();
            if (! $user || ! $user->isUnit()) {
                Auth::guard('unit')->logout();

                return back()->withErrors([
                    'username' => 'Halaman ini khusus untuk akun Unit / Ruangan. Silakan masuk melalui Login Petugas Gudang / Admin.',
                ])->onlyInput('username');
            }

            return $this->redirectUnitUser($request, $user);
        }

        return back()->withErrors([
            'username' => 'Username atau password unit salah, atau akun sedang nonaktif.',
        ])->onlyInput('username');
    }

    /**
     * Logout from Portal Permintaan Barang Ruangan.
     */
    public function portalLogout(Request $request): RedirectResponse
    {
        Auth::guard('unit')->logout();

        return redirect()->route('ruangan.portal.login');
    }

    /**
     * Redirect an authenticated unit user to their unit's request form.
     */
    private function redirectUnitUser(Request $request, $user): RedirectResponse
    {
        $unit = $user->unit;

        if (! $unit || ! $unit->is_active) {
            Auth::guard('unit')->logout();

            return back()->withErrors([
                'username' => 'Akun ini belum terhubung ke unit ruangan yang aktif. Hubungi Admin Logistik.',
            ])->onlyInput('username');
        }

        return redirect()->route('ruangan.form', ['token' => $unit->qr_token]);
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
