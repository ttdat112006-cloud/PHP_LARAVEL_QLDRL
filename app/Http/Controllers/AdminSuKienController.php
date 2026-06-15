<?php

namespace App\Http\Controllers;

use App\Models\BoPhan;
use App\Models\CauLacBo;
use App\Models\Khoa;
use App\Models\KhoaHoc;
use App\Models\Lop;
use App\Models\SuKien;
use App\Models\SuKienDoiTuong;
use App\Models\SuKienDonViToChuc;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminSuKienController extends Controller
{
    public function index()
    {
        $events = SuKien::with([
            'donViToChucs.boPhan',
            'doiTuongs.boPhan',
            'doiTuongs.khoa',
            'doiTuongs.lop',
            'doiTuongs.khoaHoc',
            'doiTuongs.clb',
            'doiTuongs.sinhVien',
            'createdBy',
        ])
            ->latest()
            ->paginate(15);
        $boPhans = BoPhan::where('trang_thai', true)->orderBy('ten_bo_phan')->get();
        $khoas = Khoa::where('trang_thai', true)->orderBy('ten_khoa')->get();
        $lops = Lop::where('trang_thai', true)->orderBy('ten_lop')->get();
        $khoaHocs = KhoaHoc::where('trang_thai', true)->orderBy('ten_kh')->get();
        $clbs = CauLacBo::where('trang_thai', true)->orderBy('ten_clb')->get();
        $users = User::where('trang_thai', true)->orderBy('ho_ten')->get();

        return view('admin.su_kien.index', compact(
            'events',
            'boPhans',
            'khoas',
            'lops',
            'khoaHocs',
            'clbs',
            'users'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ma_sk' => 'required|string|max:30|unique:su_kien,ma_sk',
            'ten_sk' => 'required|string|max:200',
            'mo_ta' => 'nullable|string',
            'ngay_to_chuc' => 'required|date',
            'dia_diem' => 'nullable|string|max:300',
            'so_luong_tham_gia' => 'nullable|integer|min:1',
            'trang_thai' => 'required|string|max:50',
            'don_vi_bo_phan_ids' => 'nullable|array',
            'don_vi_bo_phan_ids.*' => 'exists:bo_phan,id',
            'doi_tuong_toan_truong' => 'nullable|boolean',
            'doi_tuong_bo_phan_ids' => 'nullable|array',
            'doi_tuong_bo_phan_ids.*' => 'exists:bo_phan,id',
            'khoa_ids' => 'nullable|array',
            'khoa_ids.*' => 'exists:khoa,id',
            'lop_ids' => 'nullable|array',
            'lop_ids.*' => 'exists:lop,id',
            'khoa_hoc_ids' => 'nullable|array',
            'khoa_hoc_ids.*' => 'exists:khoa_hoc,id',
            'clb_ids' => 'nullable|array',
            'clb_ids.*' => 'exists:cau_lac_bo,id',
            'nguoi_phu_trach' => 'nullable|exists:users,id',
        ]);

        DB::transaction(function () use ($data) {
            $event = SuKien::create([
                'ma_sk' => $data['ma_sk'],
                'ten_sk' => $data['ten_sk'],
                'mo_ta' => $data['mo_ta'] ?? null,
                'ngay_to_chuc' => $data['ngay_to_chuc'],
                'dia_diem' => $data['dia_diem'] ?? null,
                'so_luong_tham_gia' => $data['so_luong_tham_gia'] ?? null,
                'trang_thai' => $data['trang_thai'],
                'created_by' => Auth::id(),
            ]);

            foreach ($data['don_vi_bo_phan_ids'] ?? [] as $index => $boPhanId) {
                SuKienDonViToChuc::create([
                    'sk_id' => $event->id,
                    'bo_phan_id' => $boPhanId,
                    'vai_tro_to_chuc' => $index === 0 ? 'Đơn vị chính' : 'Phối hợp',
                    'nguoi_phu_trach' => $data['nguoi_phu_trach'] ?? null,
                ]);
            }

            if (! empty($data['doi_tuong_toan_truong'])) {
                $this->addDoiTuong($event->id, 'TOAN_TRUONG');
            }

            foreach ($data['doi_tuong_bo_phan_ids'] ?? [] as $id) {
                $this->addDoiTuong($event->id, 'BO_PHAN', ['bo_phan_id' => $id]);
            }

            foreach ($data['khoa_ids'] ?? [] as $id) {
                $this->addDoiTuong($event->id, 'KHOA', ['khoa_id' => $id]);
            }

            foreach ($data['lop_ids'] ?? [] as $id) {
                $this->addDoiTuong($event->id, 'LOP', ['lop_id' => $id]);
            }

            foreach ($data['khoa_hoc_ids'] ?? [] as $id) {
                $this->addDoiTuong($event->id, 'KHOA_HOC', ['khoa_hoc_id' => $id]);
            }

            foreach ($data['clb_ids'] ?? [] as $id) {
                $this->addDoiTuong($event->id, 'CLB', ['clb_id' => $id]);
            }
        });

        return back()->with('success', 'Đã tạo sự kiện và phân bổ đối tượng tham gia.');
    }

    private function addDoiTuong(int $eventId, string $type, array $extra = []): void
    {
        SuKienDoiTuong::create([
            'sk_id' => $eventId,
            'loai_doi_tuong' => $type,
        ] + $extra);
    }
}
