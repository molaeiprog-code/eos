<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * نمایش فرم ورود
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        return view('auth.login');
    }

    /**
     * ورود کاربر
     */
    public function login(Request $request)
    {
        // بررسی محدودیت تلاش
        $this->checkTooManyFailedAttempts($request);

        // اعتبارسنجی
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'captcha' => 'required|captcha'
        ], [
            'captcha.captcha' => 'کد امنیتی وارد شده صحیح نیست.'
        ]);

        if ($validator->fails()) {
            RateLimiter::hit($this->throttleKey($request));

            return back()->withErrors($validator)->withInput();
        }

        // احراز هویت
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // بررسی فعال بودن حساب
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'حساب کاربری شما غیرفعال شده است.'
                ])->withInput();
            }

            // بررسی تأیید ایمیل
            if (!$user->email_verified_at) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'لطفاً ابتدا ایمیل خود را تأیید کنید.'
                ])->withInput();
            }

            // پاک کردن محدودیت
            RateLimiter::clear($this->throttleKey($request));

            // ثبت زمان آخرین ورود
            $user->update(['last_login_at' => now()]);

            // ریدایرکت به داشبورد مناسب
            return $this->redirectToDashboard();
        }

        // افزایش شمارشگر شکست
        RateLimiter::hit($this->throttleKey($request));

        return back()->withErrors([
            'email' => 'اطلاعات وارد شده صحیح نیست.'
        ])->withInput();
    }

    /**
     * خروج کاربر
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * ریدایرکت به داشبورد مناسب
     */
    private function redirectToDashboard()
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->role === 'manager') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isTechnician()) {
            return redirect()->route('technician.dashboard');
        }

        if ($user->isCustomer()) {
            return redirect()->route('customer.dashboard');
        }

        return redirect('/');
    }

    /**
     * بررسی محدودیت تلاش
     */
    private function checkTooManyFailedAttempts(Request $request)
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => "شما بیش از حد مجاز تلاش کرده‌اید. لطفاً {$seconds} ثانیه دیگر تلاش کنید."
        ]);
    }

    /**
     * کلید محدودیت
     */
    private function throttleKey(Request $request)
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }
}
