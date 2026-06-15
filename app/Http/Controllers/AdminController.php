<?php

namespace App\Http\Controllers;

use App\Models\BoPhan;
use App\Models\BoTieuChi;
use App\Models\CauLacBo;
use App\Models\CoVanHocTap;
use App\Models\DotDanhGia;
use App\Models\HocKy;
use App\Models\KhieuNai;
use App\Models\Khoa;
use App\Models\KhoaHoc;
use App\Models\Lop;
use App\Models\MinhChung;
use App\Models\NhatKyHeThong;
use App\Models\PhanCongCoVan;
use App\Models\PhieuDanhGia;
use App\Models\QuyTacTinhDiem;
use App\Models\Role;
use App\Models\SinhVien;
use App\Models\ThongBao;
use App\Models\TieuChi;
use App\Models\User;
use App\Models\UserBoPhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // DASHBOARD
    // ──────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'tong_sinh_vien' => SinhVien::count(),
            'tong_co_van' => CoVanHocTap::count(),
            'tong_lop' => Lop::count(),
            'tong_clb' => CauLacBo::count(),
            'dot_dang_mo' => DotDanhGia::where('trang_thai', 'Đang mở')->count(),
            'phieu_cho_duyet' => PhieuDanhGia::where('trang_thai', 'Đã nộp')->count(),
            'mc_cho_duyet' => MinhChung::where('trang_thai', 'Chờ duyệt')->count(),
            'kn_cho_xu_ly' => KhieuNai::where('trang_thai', 'Chờ xử lý')->count(),
        ];

        $recentLogs = NhatKyHeThong::with('user')
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLogs'));
    }

    // ──────────────────────────────────────────────────────────
    // USERS
    // ──────────────────────────────────────────────────────────

    public function users(Request $request)
    {
        $query = User::with('role')
            ->when($request->search, fn ($q) => $q->where('ho_ten', 'like', "%{$request->search}%")
                ->orWhere('username', 'like', "%{$request->search}%"))
            ->when($request->role, fn ($q) => $q->whereHas('role', fn ($r) => $r->where('ma_role', $request->role)));

        $users = $query->latest()->paginate(20)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function createUser()
    {
        $roles = Role::all();
        $khoas = Khoa::where('trang_thai', true)->get();
        $lops = Lop::where('trang_thai', true)->get();

        return view('admin.users.create', compact('roles', 'khoas', 'lops'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'ho_ten' => 'required|string|max:150',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'ho_ten' => $data['ho_ten'],
            'role_id' => $data['role_id'],
            'trang_thai' => true,
        ]);

        $this->log('CREATE', 'USER', "Tạo tài khoản #{$user->id} ({$user->username})", $user->id);

        return redirect('/admin/users')->with('success', 'Tạo tài khoản thành công.');
    }

    public function editUser(int $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function updateUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'ho_ten' => 'required|string|max:150',
            'email' => "required|email|unique:users,email,{$id}",
            'role_id' => 'required|exists:roles,id',
            'trang_thai' => 'required|boolean',
            'password' => 'nullable|min:6',
        ]);

        $update = [
            'ho_ten' => $data['ho_ten'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
            'trang_thai' => $data['trang_thai'],
        ];

        if ($data['password']) {
            $update['password'] = Hash::make($data['password']);
        }

        $user->update($update);
        $this->log('UPDATE', 'USER', "Cập nhật tài khoản #{$id}", $id);

        return redirect('/admin/users')->with('success', 'Cập nhật tài khoản thành công.');
    }

    public function destroyUser(int $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        $this->log('DELETE', 'USER', "Xóa tài khoản #{$id}");

        return redirect('/admin/users')->with('success', 'Đã xóa tài khoản.');
    }

    // ──────────────────────────────────────────────────────────
    // KHOA, KHOA_HOC, LOP
    // ──────────────────────────────────────────────────────────

    public function khoas()
    {
        $khoas = Khoa::withCount('lops', 'sinhViens')->latest()->paginate(20);

        return view('admin.khoa.index', compact('khoas'));
    }

    public function storeKhoa(Request $request)
    {
        $request->validate([
            'ma_khoa' => 'required|unique:khoa|max:20',
            'ten_khoa' => 'required|max:150',
        ]);
        Khoa::create($request->only('ma_khoa', 'ten_khoa', 'mo_ta') + ['trang_thai' => true]);

        return back()->with('success', 'Thêm khoa thành công.');
    }

    public function updateKhoa(Request $request, int $id)
    {
        $khoa = Khoa::findOrFail($id);
        $khoa->update($request->only('ten_khoa', 'mo_ta', 'trang_thai'));

        return back()->with('success', 'Cập nhật khoa thành công.');
    }

    public function lops()
    {
        $lops = Lop::with('khoa', 'khoaHoc')->latest()->paginate(20);
        $khoas = Khoa::where('trang_thai', true)->get();
        $khs = KhoaHoc::where('trang_thai', true)->get();

        return view('admin.lop.index', compact('lops', 'khoas', 'khs'));
    }

    public function storeLop(Request $request)
    {
        $request->validate([
            'ma_lop' => 'required|unique:lop|max:20',
            'ten_lop' => 'required|max:100',
            'khoa_id' => 'required|exists:khoa,id',
            'khoa_hoc_id' => 'required|exists:khoa_hoc,id',
        ]);
        Lop::create($request->only('ma_lop', 'ten_lop', 'khoa_id', 'khoa_hoc_id') + ['trang_thai' => true]);

        return back()->with('success', 'Thêm lớp thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // CỐ VẤN + PHÂN CÔNG
    // ──────────────────────────────────────────────────────────

    public function coVans()
    {
        $coVans = CoVanHocTap::with('user', 'khoa', 'phanCongCoVans.lop')->latest()->paginate(20);
        $users = User::whereHas('role', fn ($q) => $q->where('ma_role', 'CV'))->get();
        $khoas = Khoa::where('trang_thai', true)->get();

        return view('admin.co_van.index', compact('coVans', 'users', 'khoas'));
    }

    public function storeCoVan(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:co_van_hoc_tap,user_id',
            'ma_cv' => 'required|unique:co_van_hoc_tap|max:20',
            'ho_ten' => 'required|max:150',
            'khoa_id' => 'required|exists:khoa,id',
        ]);

        CoVanHocTap::create($request->only('user_id', 'ma_cv', 'ho_ten', 'chuc_danh', 'khoa_id', 'so_dien_thoai') + ['trang_thai' => true]);

        return back()->with('success', 'Thêm cố vấn thành công.');
    }

    public function phanCong()
    {
        $assignments = PhanCongCoVan::with('coVan', 'lop')->latest()->paginate(20);
        $coVans = CoVanHocTap::where('trang_thai', true)->with('user')->get();
        $lops = Lop::where('trang_thai', true)->get();

        return view('admin.phan_cong.index', compact('assignments', 'coVans', 'lops'));
    }

    public function storePhanCong(Request $request)
    {
        $request->validate([
            'co_van_id' => 'required|exists:co_van_hoc_tap,id',
            'lop_id' => 'required|exists:lop,id',
            'hoc_ky' => 'required|string|max:20',
        ]);

        PhanCongCoVan::updateOrCreate(
            ['co_van_id' => $request->co_van_id, 'lop_id' => $request->lop_id, 'hoc_ky' => $request->hoc_ky],
            ['trang_thai' => true]
        );

        return back()->with('success', 'Phân công cố vấn thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // CLB
    // ──────────────────────────────────────────────────────────

    public function clbs()
    {
        $clbs = CauLacBo::with('khoa')->withCount('thanhViens')->latest()->paginate(20);
        $khoas = Khoa::where('trang_thai', true)->get();

        return view('admin.clb.index', compact('clbs', 'khoas'));
    }

    public function storeClb(Request $request)
    {
        $request->validate([
            'ma_clb' => 'required|unique:cau_lac_bo|max:20',
            'ten_clb' => 'required|max:200',
        ]);
        CauLacBo::create($request->only('ma_clb', 'ten_clb', 'mo_ta', 'khoa_id', 'ngay_thanh_lap') + ['trang_thai' => true]);

        return back()->with('success', 'Thêm CLB thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // TIÊU CHÍ
    // ──────────────────────────────────────────────────────────

    public function boTieuChis()
    {
        $boTCs = BoTieuChi::withCount('tieuChis')->orderBy('thu_tu')->paginate(20);

        return view('admin.tieu_chi.bo_index', compact('boTCs'));
    }

    public function storeBoTieuChi(Request $request)
    {
        $request->validate([
            'ma_btc' => 'required|unique:bo_tieu_chi|max:20',
            'ten_btc' => 'required|max:200',
        ]);
        BoTieuChi::create($request->only('ma_btc', 'ten_btc', 'mo_ta', 'thu_tu') + ['trang_thai' => true]);

        return back()->with('success', 'Thêm bộ tiêu chí thành công.');
    }

    public function tieuChis()
    {
        $tcs = TieuChi::with('boTieuChi')->orderBy('thu_tu')->paginate(20);
        $boTCs = BoTieuChi::where('trang_thai', true)->get();

        return view('admin.tieu_chi.index', compact('tcs', 'boTCs'));
    }

    public function storeTieuChi(Request $request)
    {
        $request->validate([
            'bo_tc_id' => 'required|exists:bo_tieu_chi,id',
            'ma_tc' => 'required|unique:tieu_chi|max:30',
            'ten_tc' => 'required|max:300',
            'loai' => 'required|in:Tu đánh giá,Minh chứng',
        ]);
        TieuChi::create($request->only('bo_tc_id', 'ma_tc', 'ten_tc', 'mo_ta', 'loai', 'thu_tu') + ['trang_thai' => true]);

        return back()->with('success', 'Thêm tiêu chí thành công.');
    }

    public function quyTacs()
    {
        $qts = QuyTacTinhDiem::where('trang_thai', true)->latest()->paginate(20);

        return view('admin.quy_tac.index', compact('qts'));
    }

    public function storeQuyTac(Request $request)
    {
        $request->validate([
            'ten_qt' => 'required|max:200',
            'tong_diem_max' => 'required|numeric|min:1',
            'nguong_xuat_sac' => 'required|numeric',
            'nguong_tot' => 'required|numeric',
            'nguong_kha' => 'required|numeric',
            'nguong_tb' => 'required|numeric',
        ]);

        QuyTacTinhDiem::create($request->only(
            'ten_qt', 'mo_ta', 'tong_diem_max',
            'nguong_xuat_sac', 'nguong_tot', 'nguong_kha', 'nguong_tb',
            'ap_dung_tu'
        ) + ['trang_thai' => true, 'created_by' => Auth::id()]);

        return back()->with('success', 'Thêm quy tắc tính điểm thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // ĐỢT ĐÁNH GIÁ (Admin)
    // ──────────────────────────────────────────────────────────

    public function dotDanhGias()
    {
        $dots = DotDanhGia::with('quyTac', 'createdBy', 'hocKy.namHoc')->latest()->paginate(20);
        $qts = QuyTacTinhDiem::where('trang_thai', true)->get();
        $hocKys = HocKy::with('namHoc')->where('trang_thai', true)->latest()->get();

        return view('admin.dot_danh_gia.index', compact('dots', 'qts', 'hocKys'));
    }

    public function storeDotDanhGia(Request $request)
    {
        $request->validate([
            'ma_dot' => 'required|unique:dot_danh_gia|max:30',
            'ten_dot' => 'required|max:200',
            'hoc_ky_id' => 'nullable|exists:hoc_ky,id',
            'hoc_ky' => 'required|max:20',
            'nam_hoc' => 'required|max:10',
            'quy_tac_id' => 'required|exists:quy_tac_tinh_diem,id',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau',
        ]);

        DotDanhGia::create($request->only(
            'ma_dot', 'ten_dot', 'hoc_ky_id', 'hoc_ky', 'nam_hoc',
            'quy_tac_id', 'ngay_bat_dau', 'ngay_ket_thuc', 'mo_ta'
        ) + ['trang_thai' => 'Chưa mở', 'created_by' => Auth::id()]);

        return back()->with('success', 'Tạo đợt đánh giá thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // BỘ PHẬN + PHÂN QUYỀN BỘ PHẬN
    // ──────────────────────────────────────────────────────────

    public function boPhan()
    {
        $bps = BoPhan::with('khoa', 'boPhanCha')->latest()->paginate(20);
        $khoas = Khoa::where('trang_thai', true)->get();
        $clbs = CauLacBo::where('trang_thai', true)->get();
        $parents = BoPhan::where('trang_thai', true)->get();

        return view('admin.bo_phan.index', compact('bps', 'khoas', 'clbs', 'parents'));
    }

    public function storeBoPhan(Request $request)
    {
        $request->validate([
            'ma_bo_phan' => 'required|unique:bo_phan|max:30',
            'ten_bo_phan' => 'required|max:200',
            'loai_bo_phan' => 'required|in:Khoa,Bộ môn,Phòng ban,Đoàn - Hội,CLB,Khác',
        ]);

        BoPhan::create($request->only(
            'ma_bo_phan', 'ten_bo_phan', 'loai_bo_phan',
            'khoa_id', 'clb_id', 'bo_phan_cha_id', 'mo_ta'
        ) + ['trang_thai' => true]);

        return back()->with('success', 'Thêm bộ phận thành công.');
    }

    public function ganUserBoPhan(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bo_phan_id' => 'required|exists:bo_phan,id',
            'chuc_vu_id' => 'nullable|exists:chuc_vu_bo_phan,id',
            'tu_ngay' => 'required|date',
        ]);

        UserBoPhan::updateOrCreate(
            ['user_id' => $request->user_id, 'bo_phan_id' => $request->bo_phan_id, 'tu_ngay' => $request->tu_ngay],
            ['chuc_vu_id' => $request->chuc_vu_id, 'trang_thai' => true]
        );

        return back()->with('success', 'Gán người dùng vào bộ phận thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // THÔNG BÁO
    // ──────────────────────────────────────────────────────────

    public function thongBaos()
    {
        $tbs = ThongBao::with('guiBoi')->latest()->paginate(20);
        $roles = Role::all();
        $khoas = Khoa::where('trang_thai', true)->get();
        $lops = Lop::where('trang_thai', true)->get();

        return view('admin.thong_bao.index', compact('tbs', 'roles', 'khoas', 'lops'));
    }

    public function storeThongBao(Request $request)
    {
        $request->validate([
            'tieu_de' => 'required|max:300',
            'noi_dung' => 'required',
            'loai' => 'required',
            'doi_tuong_nhan' => 'required',
        ]);

        ThongBao::create($request->only(
            'tieu_de', 'noi_dung', 'loai',
            'doi_tuong_nhan', 'khoa_id', 'lop_id', 'role_nhan'
        ) + ['gui_boi' => Auth::id()]);

        return back()->with('success', 'Gửi thông báo thành công.');
    }

    // ──────────────────────────────────────────────────────────
    // NHẬT KÝ HỆ THỐNG
    // ──────────────────────────────────────────────────────────

    public function nhatKy(Request $request)
    {
        $logs = NhatKyHeThong::with('user')
            ->when($request->module, fn ($q) => $q->where('module', $request->module))
            ->when($request->hanh_dong, fn ($q) => $q->where('hanh_dong', $request->hanh_dong))
            ->latest('created_at')
            ->paginate(50);

        return view('admin.nhat_ky.index', compact('logs'));
    }

    // ──────────────────────────────────────────────────────────
    // HELPER
    // ──────────────────────────────────────────────────────────

    private function log(string $hanhDong, string $module, string $moTa, ?int $doiTuongId = null): void
    {
        NhatKyHeThong::create([
            'user_id' => Auth::id(),
            'hanh_dong' => $hanhDong,
            'module' => $module,
            'mo_ta' => $moTa,
            'doi_tuong_id' => $doiTuongId,
            'ip_address' => request()->ip(),
        ]);
    }
}
