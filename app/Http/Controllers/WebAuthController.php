<?php

namespace App\Http\Controllers;

use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WebAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = NguoiDung::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->mat_khau_hash)) {
            Auth::login($user, $request->has('remember'));
            $request->session()->regenerate();
            return $this->redirectUser();
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác hoặc tài khoản không tồn tại.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    protected function redirectUser()
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        if (in_array('admin_he_thong', $roleCodes) || in_array('phong_ctsv', $roleCodes)) {
            return redirect('/pctsv');
        } elseif (in_array('co_van_hoc_tap', $roleCodes)) {
            return redirect('/advisor');
        } elseif (in_array('ban_can_su_lop', $roleCodes)) {
            return redirect('/monitor');
        } elseif (in_array('sinh_vien', $roleCodes)) {
            return redirect('/student');
        } elseif (in_array('don_vi_to_chuc', $roleCodes)) {
            return redirect('/btc');
        }

        return redirect('/');
    }
}
