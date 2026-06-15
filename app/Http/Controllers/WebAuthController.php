<?php

namespace App\Http\Controllers;

use App\Models\NhatKyHeThong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cho phép đăng nhập bằng username hoặc email
        $field = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        if (Auth::attempt([$field => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Kiểm tra tài khoản có bị khóa không
            if (! $user->trang_thai) {
                Auth::logout();

                return back()->withErrors(['username' => 'Tài khoản của bạn đã bị khóa.']);
            }

            // Cập nhật last_login
            $user->update(['last_login' => now()]);

            // Ghi nhật ký
            NhatKyHeThong::create([
                'user_id' => $user->id,
                'hanh_dong' => 'LOGIN',
                'module' => 'AUTH',
                'mo_ta' => 'Đăng nhập thành công',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $this->redirectByRole($user);
        }

        return back()->withErrors([
            'username' => 'Tên đăng nhập hoặc mật khẩu không đúng.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            NhatKyHeThong::create([
                'user_id' => $user->id,
                'hanh_dong' => 'LOGOUT',
                'module' => 'AUTH',
                'mo_ta' => 'Đăng xuất',
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Redirect đúng dashboard theo role */
    private function redirectByRole($user)
    {
        return match ($user->role?->ma_role) {
            'ADMIN' => redirect('/admin'),
            'CTSV' => redirect('/ctsv'),
            'CV' => redirect('/advisor'),
            'SV' => redirect('/student'),
            default => redirect('/student'),
        };
    }
}
