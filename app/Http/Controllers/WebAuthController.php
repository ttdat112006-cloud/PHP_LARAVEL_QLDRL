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
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $username = $credentials['username'];
        $user = null;

        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $user = NguoiDung::where('email', $username)->first();
        } else {
            // Find by student code
            $student = \App\Models\SinhVien::where('ma_sinh_vien', $username)->first();
            if ($student) {
                $user = NguoiDung::find($student->nguoi_dung_id);
            } else {
                // Find by staff code
                $staff = \App\Models\NhanSu::where('ma_nhan_su', $username)->first();
                if ($staff) {
                    $user = NguoiDung::find($staff->nguoi_dung_id);
                }
            }
        }

        if ($user && Hash::check($credentials['password'], $user->mat_khau_hash)) {
            Auth::login($user, $request->has('remember'));
            $request->session()->regenerate();
            return $this->redirectUser();
        }

        return back()->withErrors([
            'username' => 'Thông tin đăng nhập không chính xác hoặc tài khoản không tồn tại.',
        ])->onlyInput('username');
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

        if (in_array('admin_he_thong', $roleCodes)) {
            return redirect('/admin');
        } elseif (in_array('phong_ctsv', $roleCodes)) {
            return redirect('/pctsv');
        } elseif (in_array('giang_vien', $roleCodes)) {
            return redirect('/teacher');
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
