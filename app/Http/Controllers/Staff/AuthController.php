<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Screen 15: Halaman Login Karyawan (ID Karyawan + PIN 6 digit).
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isStaff()) {
            return redirect()->route('staff.order.index');
        }

        return view('staff.auth.login');
    }

    /**
     * Proses login Staf Bar menggunakan ID Karyawan (username) + PIN 6 digit.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'pin' => ['required', 'digits:6'],
        ], [
            'username.required' => 'ID Karyawan wajib diisi.',
            'pin.required' => 'PIN 6 digit wajib diisi.',
            'pin.digits' => 'PIN harus berupa 6 digit angka.',
        ]);

        $attempt = Auth::attempt([
            'username' => strtoupper(trim($credentials['username'])),
            'password' => $credentials['pin'],
        ], $request->boolean('remember'));

        if (! $attempt) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'ID Karyawan atau PIN salah.']);
        }

        if (Auth::user()->role !== User::ROLE_STAFF) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun ini bukan akun Staf Bar.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('staff.order.index'));
    }

    /**
     * Logout Staf Bar.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }
}

