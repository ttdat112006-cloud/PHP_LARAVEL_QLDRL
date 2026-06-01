<?php

namespace App\Http\Controllers;

use App\Models\SuKien;
use App\Models\DangKySuKien;
use App\Models\SinhVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuKienController extends Controller
{
    /**
     * Display a list of events/posts depending on user role.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Check user role via relationship
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        $query = SuKien::query()->with(['donViToChuc', 'tieuChi']);

        if (in_array('admin_he_thong', $roleCodes) || in_array('phong_ctsv', $roleCodes)) {
            // Admin and PCTSV see all posts
            $events = $query->latest('ngay_tao')->get();
        } elseif (in_array('don_vi_to_chuc', $roleCodes) || in_array('giang_vien', $roleCodes)) {
            // Organizer/Lecturer see their created posts or approved posts
            $events = $query->where('nguoi_tao_id', $user->id)
                ->orWhere('trang_thai_duyet', 'da_duyet')
                ->latest('ngay_tao')
                ->get();
        } else {
            // Student sees only approved posts target to them
            // Check student major, class, and education system to filter if needed
            $sinhVien = $user->sinhVien;
            
            $events = $query->where('trang_thai_duyet', 'da_duyet')
                ->where('trang_thai', 'hoat_dong')
                ->latest('ngay_tao')
                ->get()
                ->filter(function ($event) use ($sinhVien) {
                    if (!$event->doi_tuong_loc) {
                        return true;
                    }
                    $filters = $event->doi_tuong_loc;
                    
                    // Filter by education system (he_dao_tao)
                    if (!empty($filters['he_dao_tao_ids']) && $sinhVien) {
                        $heDaoTaoId = $sinhVien->lop->he_dao_tao_id;
                        if (!in_array($heDaoTaoId, $filters['he_dao_tao_ids'])) {
                            return false;
                        }
                    }

                    // Filter by faculty
                    if (!empty($filters['khoa_ids']) && $sinhVien) {
                        $khoaId = $sinhVien->lop->nganh->khoa_id;
                        if (!in_array($khoaId, $filters['khoa_ids'])) {
                            return false;
                        }
                    }

                    return true;
                })->values();
        }

        return response()->json($events);
    }

    /**
     * Store a new event post (created by organizers, default: waiting for approval).
     */
    public function store(Request $request)
    {
        $request->validate([
            'ky_danh_gia_id' => 'nullable|exists:ky_danh_gia,id',
            'don_vi_to_chuc_id' => 'nullable|exists:don_vi,id',
            'tieu_chi_id' => 'nullable|exists:tieu_chi,id',
            'ten_su_kien' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'diem_du_kien' => 'required|numeric|min:0',
            'thoi_gian_bat_dau' => 'required|date',
            'thoi_gian_ket_thuc' => 'required|date|after:thoi_gian_bat_dau',
            'dia_diem' => 'nullable|string|max:255',
            'yeu_cau_dang_ky_truoc' => 'boolean',
            'he_dao_tao_ids' => 'nullable|array',
            'khoa_ids' => 'nullable|array',
        ]);

        $filters = [];
        if ($request->has('he_dao_tao_ids')) {
            $filters['he_dao_tao_ids'] = $request->input('he_dao_tao_ids');
        }
        if ($request->has('khoa_ids')) {
            $filters['khoa_ids'] = $request->input('khoa_ids');
        }

        $event = SuKien::create([
            'ky_danh_gia_id' => $request->ky_danh_gia_id,
            'don_vi_to_chuc_id' => $request->don_vi_to_chuc_id,
            'tieu_chi_id' => $request->tieu_chi_id,
            'ten_su_kien' => $request->ten_su_kien,
            'mo_ta' => $request->mo_ta,
            'diem_du_kien' => $request->diem_du_kien,
            'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc,
            'dia_diem' => $request->dia_diem,
            'yeu_cau_dang_ky_truoc' => $request->input('yeu_cau_dang_ky_truoc', true),
            'trang_thai' => 'hoat_dong',
            'trang_thai_duyet' => 'cho_duyet', // Wait for PCTSV approval
            'doi_tuong_loc' => count($filters) > 0 ? $filters : null,
            'nguoi_tao_id' => Auth::id(),
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Tạo sự kiện thành công, đang chờ Phòng CTSV phê duyệt bài đăng.',
                'event' => $event
            ], 201);
        }

        return back()->with('success', 'Tạo bài đăng sự kiện thành công! Đang chờ duyệt.');
    }

    /**
     * Approve or reject event posts (PCTSV action).
     */
    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $roleCodes = $user->vaiTros->pluck('ma_vai_tro')->toArray();

        if (!in_array('phong_ctsv', $roleCodes) && !in_array('admin_he_thong', $roleCodes)) {
            return response()->json(['message' => 'Bạn không có quyền thực hiện hành động này.'], 403);
        }

        $request->validate([
            'hanh_dong' => 'required|in:duyet,tu_choi',
            'ly_do_tu_choi' => 'required_if:hanh_dong,tu_choi|string|nullable',
        ]);

        $event = SuKien::findOrFail($id);

        if ($request->hanh_dong == 'duyet') {
            $event->update([
                'trang_thai_duyet' => 'da_duyet',
                'nguoi_duyet_id' => $user->id,
                'ly_do_tu_choi' => null,
            ]);
            $msg = 'Bài đăng sự kiện đã được phê duyệt thành công và hiển thị cho sinh viên.';
        } else {
            $event->update([
                'trang_thai_duyet' => 'tu_choi',
                'nguoi_duyet_id' => $user->id,
                'ly_do_tu_choi' => $request->ly_do_tu_choi,
            ]);
            $msg = 'Đã từ chối duyệt bài đăng sự kiện.';
        }

        if (request()->expectsJson()) {
            return response()->json([
                'message' => $msg,
                'event' => $event
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Student registers for the event.
     */
    public function register($id)
    {
        $user = Auth::user();
        $sinhVien = $user->sinhVien;

        if (!$sinhVien) {
            return response()->json(['message' => 'Chỉ tài khoản sinh viên mới được đăng ký tham gia sự kiện.'], 403);
        }

        $event = SuKien::findOrFail($id);

        if ($event->trang_thai_duyet !== 'da_duyet') {
            return response()->json(['message' => 'Sự kiện này chưa được phê duyệt.'], 400);
        }

        // Verify eligibility criteria filter
        if ($event->doi_tuong_loc) {
            $filters = $event->doi_tuong_loc;
            if (!empty($filters['he_dao_tao_ids'])) {
                $heDaoTaoId = $sinhVien->lop->he_dao_tao_id;
                if (!in_array($heDaoTaoId, $filters['he_dao_tao_ids'])) {
                    return response()->json(['message' => 'Bạn không thuộc hệ đào tạo được phép tham gia sự kiện này.'], 400);
                }
            }
            if (!empty($filters['khoa_ids'])) {
                $khoaId = $sinhVien->lop->nganh->khoa_id;
                if (!in_array($khoaId, $filters['khoa_ids'])) {
                    return response()->json(['message' => 'Bạn không thuộc Khoa được phép tham gia sự kiện này.'], 400);
                }
            }
        }

        $registration = DangKySuKien::firstOrCreate(
            [
                'su_kien_id' => $event->id,
                'sinh_vien_id' => $sinhVien->id,
            ],
            [
                'trang_thai' => 'da_dang_ky',
            ]
        );

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Đăng ký tham gia sự kiện thành công!',
                'registration' => $registration
            ]);
        }

        return back()->with('success', 'Đăng ký tham gia sự kiện thành công!');
    }
}
