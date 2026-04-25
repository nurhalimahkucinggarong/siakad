<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    // =====================================================
    // SHOW LOGIN FORM
    // =====================================================

    /**
     * Tampilkan halaman login.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    // =====================================================
    // LOGIN
    // =====================================================

    /**
     * Proses login user.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 6 karakter.',
        ]);

        $remember = $request->boolean('remember');

        // Cek apakah user terdaftar
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email tidak terdaftar.']);
        }

        // Cek apakah akun aktif
        if (!$user->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi administrator.']);
        }

        // Attempt login
        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user());
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['password' => 'Email atau kata sandi salah.']);
    }

    // =====================================================
    // LOGOUT
    // =====================================================

    /**
     * Proses logout user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil keluar dari sistem.');
    }

    // =====================================================
    // DASHBOARD
    // =====================================================

    /**
     * Tampilkan dashboard sesuai role.
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        return view('dashboard', compact('user'));
    }

    // =====================================================
    // PRIVATE HELPER
    // =====================================================

    /**
     * Redirect user sesuai role setelah login berhasil.
     */
    private function redirectByRole(User $user): RedirectResponse
{
    if ($user->role === 'wali_murid') {
        if (!$user->siswa_id) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda belum terhubung dengan data siswa.']);
        }
    
    
    }
    return redirect()->route('dashboard.index');
}
    }

