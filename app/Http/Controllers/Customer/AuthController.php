<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\SendOtpRequest;
use App\Http\Requests\Customer\VerifyOtpRequest;
use App\Models\Customer;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly OtpService $otpService)
    {
    }

    /**
     * Splash Screen (auto-redirect langsung ke Beranda tanpa perlu login).
     */
    public function splash(): View
    {
        $targetUrl = route('customer.home');

        return view('customer.auth.splash', compact('targetUrl'));
    }

    /**
     * Welcome Screen (langsung mulai pesan tanpa login/daftar akun).
     */
    public function welcome(): View
    {
        return view('customer.auth.welcome');
    }

    /**
     * Form input nomor telepon (+62).
     */
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has('customer_id')) {
            return redirect()->route('customer.home');
        }

        return view('customer.auth.login');
    }

    /**
     * Generate OTP 6 digit dan arahkan ke halaman verifikasi.
     */
    public function sendOtp(SendOtpRequest $request): RedirectResponse
    {
        $phone = $this->otpService->normalizePhone($request->validated('phone'));
        $otp = $this->otpService->generate($phone);

        session(['otp_pending_phone' => $phone]);

        return redirect()
            ->route('customer.otp.show')
            ->with('dev_otp', $otp)
            ->with('success', 'Kode OTP dikirim ke ' . $phone);
    }

    /**
     * Halaman input 6 kotak OTP.
     */
    public function showVerifyOtp(): View|RedirectResponse
    {
        $phone = session('otp_pending_phone');
        if (! $phone) {
            return redirect()->route('customer.login');
        }

        return view('customer.auth.otp', compact('phone'));
    }

    /**
     * Verifikasi OTP, buat/ambil akun Customer, dan simpan ke session.
     */
    public function verifyOtp(VerifyOtpRequest $request): RedirectResponse
    {
        $phone = session('otp_pending_phone');
        if (! $phone) {
            return redirect()->route('customer.login');
        }

        if (! $this->otpService->verify($phone, $request->validated('otp'))) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        $customer = Customer::firstOrCreate(
            ['phone' => $phone],
            ['name' => null, 'loyalty_points' => 0]
        );

        session()->forget('otp_pending_phone');
        session(['customer_id' => $customer->id]);

        return redirect()->route('customer.home');
    }

    /**
     * Kirim ulang OTP.
     */
    public function resendOtp(): RedirectResponse
    {
        $phone = session('otp_pending_phone');
        if (! $phone) {
            return redirect()->route('customer.login');
        }

        $otp = $this->otpService->generate($phone);

        return back()
            ->with('dev_otp', $otp)
            ->with('success', 'Kode OTP baru telah dikirim.');
    }

    /**
     * Logout pelanggan.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['customer_id', 'qrhytm_cart']);

        return redirect()->route('customer.welcome');
    }
}

