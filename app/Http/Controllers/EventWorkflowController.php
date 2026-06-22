<?php

namespace App\Http\Controllers;

use App\Models\BoPhan;
use App\Models\CauLacBo;
use App\Models\ChiTietDanhGia;
use App\Models\DotDanhGia;
use App\Models\Khoa;
use App\Models\KhoaHoc;
use App\Models\LichSuXuLySuKien;
use App\Models\Lop;
use App\Models\PhieuDanhGia;
use App\Models\SinhVien;
use App\Models\SuKien;
use App\Models\SuKienCauHinhDiem;
use App\Models\SuKienDiemCongSinhVien;
use App\Models\SuKienDoiTuong;
use App\Models\SuKienDonViToChuc;
use App\Models\ThamGiaSuKien;
use App\Models\TieuChi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EventWorkflowController extends Controller
{
    public function index(Request $request)
    {
        $this->assertCanAccess();

        $query = SuKien::with([
            'clb',
            'createdBy',
            'donViToChucs.boPhan',
            'doiTuongs.boPhan',
            'doiTuongs.khoa',
            'doiTuongs.lop',
            'doiTuongs.khoaHoc',
            'doiTuongs.clb',
            'doiTuongs.sinhVien',
            'phanCongs',
            'thamGias.sinhVien',
        ])
            ->when($request->filled('trang_thai'), fn ($builder) => $builder
                ->where('trang_thai_quy_trinh', $request->string('trang_thai')))
            ->when($request->filled('search'), fn ($builder) => $builder
                ->where(function ($search) use ($request) {
                    $keyword = '%'.$request->string('search').'%';
                    $search->where('ten_sk', 'like', $keyword)
                        ->orWhere('ma_sk', 'like', $keyword);
                }));

        if ($this->isClubManager() && ! $this->canReview()) {
            $query->whereIn('clb_id', $this->managedClubIds());
        }

        $events = $query->latest()->paginate(12)->withQueryString();
        $userIds = $events->getCollection()
            ->flatMap(fn (SuKien $event) => [
                $event->nguoi_duyet_id,
                $event->nguoi_giam_sat_id,
            ])
            ->merge($events->getCollection()->flatMap(fn (SuKien $event) => $event->phanCongs->pluck('user_id')))
            ->filter()
            ->unique();
        $eventUsers = User::whereIn('id', $userIds)->get()->keyBy('id');

        $clbs = $this->availableClubs();
        $boPhans = BoPhan::where('trang_thai', true)->orderBy('ten_bo_phan')->get();
        $khoas = Khoa::where('trang_thai', true)->orderBy('ten_khoa')->get();
        $lops = Lop::where('trang_thai', true)->orderBy('ten_lop')->get();
        $khoaHocs = KhoaHoc::where('trang_thai', true)->orderBy('ten_kh')->get();
        $users = User::where('trang_thai', true)->orderBy('ho_ten')->get();
        $dots = DotDanhGia::latest()->get();
        $tieuChis = TieuChi::where('trang_thai', true)->orderBy('ma_tc')->get();
        $scoreConfigs = SuKienCauHinhDiem::with('tieuChi')->whereIn('sk_id', $events->pluck('id'))->get()->groupBy('sk_id');
        $scoreProposals = SuKienDiemCongSinhVien::whereIn('sk_id', $events->pluck('id'))->get()->groupBy('sk_id');
        $statuses = $this->statuses();
        $canReview = $this->canReview();

        return view('admin.su_kien.workflow', compact(
            'events',
            'eventUsers',
            'clbs',
            'boPhans',
            'khoas',
            'lops',
            'khoaHocs',
            'users',
            'dots',
            'tieuChis',
            'scoreConfigs',
            'scoreProposals',
            'statuses',
            'canReview',
        ));
    }

    public function store(Request $request)
    {
        $this->assertCanCreate();

        $managedClubIds = $this->managedClubIds();
        $data = $request->validate([
            'ma_sk' => 'required|string|max:30|unique:su_kien,ma_sk',
            'ten_sk' => 'required|string|max:200',
            'mo_ta' => 'nullable|string|max:5000',
            'clb_id' => [
                $this->isClubManager() && ! $this->canReview() ? 'required' : 'nullable',
                'exists:cau_lac_bo,id',
                function (string $attribute, mixed $value, \Closure $fail) use ($managedClubIds) {
                    if ($this->isClubManager() && ! $this->canReview() && ! $managedClubIds->contains((int) $value)) {
                        $fail('Bạn chỉ được tạo sự kiện cho câu lạc bộ mình đang quản lý.');
                    }
                },
            ],
            'mo_dang_ky_luc' => 'nullable|date',
            'dong_dang_ky_luc' => 'nullable|date',
            'bat_dau_luc' => 'required|date',
            'ket_thuc_luc' => 'required|date|after:bat_dau_luc',
            'dia_diem' => 'nullable|string|max:300',
            'so_luong_tham_gia' => 'nullable|integer|min:1',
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
            'gui_duyet' => 'nullable|boolean',
        ]);

        if (! empty($data['mo_dang_ky_luc']) && ! empty($data['dong_dang_ky_luc'])
            && strtotime($data['dong_dang_ky_luc']) < strtotime($data['mo_dang_ky_luc'])) {
            return back()->withErrors(['dong_dang_ky_luc' => 'Thời gian đóng đăng ký phải sau thời gian mở đăng ký.'])->withInput();
        }

        if (! empty($data['dong_dang_ky_luc']) && strtotime($data['bat_dau_luc']) < strtotime($data['dong_dang_ky_luc'])) {
            return back()->withErrors(['bat_dau_luc' => 'Thời gian bắt đầu phải sau thời gian đóng đăng ký.'])->withInput();
        }

        DB::transaction(function () use ($data) {
            $event = new SuKien;
            $event->ma_sk = $data['ma_sk'];
            $event->ten_sk = $data['ten_sk'];
            $event->mo_ta = $data['mo_ta'] ?? null;
            $event->ngay_to_chuc = $data['bat_dau_luc'];
            $event->mo_dang_ky_luc = $data['mo_dang_ky_luc'] ?? null;
            $event->dong_dang_ky_luc = $data['dong_dang_ky_luc'] ?? null;
            $event->bat_dau_luc = $data['bat_dau_luc'];
            $event->ket_thuc_luc = $data['ket_thuc_luc'];
            $event->dia_diem = $data['dia_diem'] ?? null;
            $event->so_luong_tham_gia = $data['so_luong_tham_gia'] ?? null;
            $event->clb_id = $data['clb_id'] ?? null;
            $event->loai_don_vi_tao = $event->clb_id ? 'CLB' : 'CTSV';
            $event->trang_thai = 'Sắp diễn ra';
            $event->trang_thai_quy_trinh = ! empty($data['gui_duyet']) ? 'Chờ duyệt' : 'Nháp';
            $event->created_by = Auth::id();
            $event->save();

            if ($event->clb_id) {
                SuKienDonViToChuc::create([
                    'sk_id' => $event->id,
                    'clb_id' => $event->clb_id,
                    'vai_tro_to_chuc' => 'Đơn vị chính',
                    'nguoi_phu_trach' => Auth::id(),
                ]);
            }

            foreach ($data['don_vi_bo_phan_ids'] ?? [] as $index => $boPhanId) {
                SuKienDonViToChuc::create([
                    'sk_id' => $event->id,
                    'bo_phan_id' => $boPhanId,
                    'vai_tro_to_chuc' => $index === 0 && ! $event->clb_id ? 'Đơn vị chính' : 'Phối hợp',
                    'nguoi_phu_trach' => Auth::id(),
                ]);
            }

            $this->storeAudiences($event->id, $data);
            $this->log($event, 'Tạo sự kiện', null, $event->trang_thai_quy_trinh);
        });

        return back()->with('success', ! empty($data['gui_duyet'])
            ? 'Đã tạo và gửi sự kiện chờ duyệt.'
            : 'Đã lưu bản nháp sự kiện.');
    }

    public function submit(int $id)
    {
        $event = SuKien::findOrFail($id);
        $this->assertCanManage($event);

        abort_unless(in_array($event->trang_thai_quy_trinh, ['Nháp', 'Từ chối'], true), 422);

        $oldStatus = $event->trang_thai_quy_trinh;
        $event->trang_thai_quy_trinh = 'Chờ duyệt';
        $event->ly_do_tu_choi = null;
        $event->save();
        $this->log($event, 'Gửi duyệt', $oldStatus, 'Chờ duyệt');

        return back()->with('success', 'Đã gửi sự kiện đến bộ phận duyệt.');
    }

    public function review(Request $request, int $id)
    {
        abort_unless($this->canReview(), 403);

        $event = SuKien::findOrFail($id);
        abort_unless($event->trang_thai_quy_trinh === 'Chờ duyệt', 422);

        $data = $request->validate([
            'hanh_dong' => ['required', Rule::in(['duyet', 'tu_choi'])],
            'nguoi_giam_sat_id' => 'required_if:hanh_dong,duyet|nullable|exists:users,id',
            'ghi_chu' => 'nullable|string|max:2000',
            'bat_dau_som' => 'nullable|boolean',
        ]);

        $oldStatus = $event->trang_thai_quy_trinh;
        if ($data['hanh_dong'] === 'duyet') {
            $event->trang_thai_quy_trinh = 'Đã duyệt';
            $event->nguoi_duyet_id = Auth::id();
            $event->ngay_duyet = now();
            $event->ly_do_tu_choi = null;
            $event->nguoi_giam_sat_id = $data['nguoi_giam_sat_id'];
            $event->ghi_chu_giam_sat = $data['ghi_chu'] ?? null;
            $message = 'Đã duyệt và phân công người giám sát sự kiện.';
        } else {
            $event->trang_thai_quy_trinh = 'Từ chối';
            $event->nguoi_duyet_id = Auth::id();
            $event->ngay_duyet = now();
            $event->ly_do_tu_choi = $data['ghi_chu'] ?? 'Chưa đáp ứng yêu cầu tổ chức.';
            $message = 'Đã từ chối sự kiện.';
        }
        $event->save();

        $this->log($event, $data['hanh_dong'] === 'duyet' ? 'Duyệt' : 'Từ chối', $oldStatus, $event->trang_thai_quy_trinh, $data['ghi_chu'] ?? null);

        return back()->with('success', $message);
    }

    public function assignSupervisor(Request $request, int $id)
    {
        abort_unless($this->canReview(), 403);

        $data = $request->validate([
            'nguoi_giam_sat_id' => 'required|exists:users,id',
            'ghi_chu_giam_sat' => 'nullable|string|max:2000',
        ]);
        $event = SuKien::findOrFail($id);
        abort_if(in_array($event->trang_thai_quy_trinh, ['Đã kết thúc', 'Đã tổng kết', 'Đã hủy'], true), 422);

        $event->nguoi_giam_sat_id = $data['nguoi_giam_sat_id'];
        $event->ghi_chu_giam_sat = $data['ghi_chu_giam_sat'] ?? null;
        $event->save();
        $this->log($event, 'Phân công giám sát', $event->trang_thai_quy_trinh, $event->trang_thai_quy_trinh, $data['ghi_chu_giam_sat'] ?? null);

        return back()->with('success', 'Đã cập nhật người giám sát sự kiện.');
    }

    public function transition(Request $request, int $id)
    {
        $event = SuKien::findOrFail($id);
        $this->assertCanOperate($event);

        $data = $request->validate([
            'hanh_dong' => ['required', Rule::in(['mo_dang_ky', 'bat_dau', 'ket_thuc', 'tong_ket', 'huy'])],
            'ghi_chu' => 'nullable|string|max:2000',
            'bat_dau_som' => 'nullable|boolean',
        ]);

        $transitions = [
            'mo_dang_ky' => [['Đã duyệt'], 'Mở đăng ký'],
            'bat_dau' => [['Đã duyệt', 'Mở đăng ký'], 'Đang diễn ra'],
            'ket_thuc' => [['Đang diễn ra'], 'Đã kết thúc'],
            'tong_ket' => [['Đã kết thúc'], 'Đã tổng kết'],
            'huy' => [['Nháp', 'Chờ duyệt', 'Đã duyệt', 'Mở đăng ký', 'Đang diễn ra'], 'Đã hủy'],
        ];
        [$allowedStatuses, $newStatus] = $transitions[$data['hanh_dong']];
        if (! in_array($event->trang_thai_quy_trinh, $allowedStatuses, true)) {
            return back()->withErrors(['msg' => 'Trạng thái sự kiện không phù hợp với thao tác.']);
        }

        if ($data['hanh_dong'] === 'bat_dau') {
            if (now()->lt($event->bat_dau_luc) && ! ($request->boolean('bat_dau_som') && $this->canReview())) {
                return back()->withErrors(['msg' => 'Chưa đến thời gian bắt đầu sự kiện. Thời gian dự kiến: '.$event->bat_dau_luc->format('d/m/Y H:i').'.']);
            }
        }
        if ($data['hanh_dong'] === 'ket_thuc') {
            if (now()->lt($event->ket_thuc_luc)) {
                return back()->withErrors(['msg' => 'Chưa đến thời gian kết thúc sự kiện. Thời gian dự kiến: '.$event->ket_thuc_luc->format('d/m/Y H:i').'.']);
            }
        }

        $oldStatus = $event->trang_thai_quy_trinh;
        $event->trang_thai_quy_trinh = $newStatus;
        $event->trang_thai = match ($newStatus) {
            'Đang diễn ra' => 'Đang diễn ra',
            'Đã kết thúc', 'Đã tổng kết' => 'Đã kết thúc',
            'Đã hủy' => 'Hủy',
            default => 'Sắp diễn ra',
        };
        $event->save();
        $this->log($event, $newStatus, $oldStatus, $newStatus, $data['ghi_chu'] ?? null);

        return back()->with('success', "Đã chuyển sự kiện sang trạng thái: {$newStatus}.");
    }

    public function configureScore(Request $request, int $id)
    {
        $event = SuKien::findOrFail($id);
        $this->assertCanManage($event);

        $data = $request->validate([
            'dot_id' => 'required|exists:dot_danh_gia,id',
            'tieu_chi_id' => 'required|exists:tieu_chi,id',
            'diem_cong' => 'required|numeric|min:0.25|max:100',
            'diem_toi_da' => 'nullable|numeric|min:0.25|max:100',
            'dieu_kien_nhan_diem' => 'required|string|max:80',
            'ghi_chu' => 'nullable|string|max:1000',
        ]);

        $event->dot_id = $data['dot_id'];
        $event->save();

        SuKienCauHinhDiem::updateOrCreate(
            ['sk_id' => $event->id, 'tieu_chi_id' => $data['tieu_chi_id']],
            [
                'diem_cong' => $data['diem_cong'],
                'diem_toi_da' => $data['diem_toi_da'] ?? $data['diem_cong'],
                'dieu_kien_nhan_diem' => $data['dieu_kien_nhan_diem'],
                'tu_dong_cong' => false,
                'ghi_chu' => $data['ghi_chu'] ?? null,
            ]
        );

        $this->log($event, 'Cấu hình điểm', $event->trang_thai_quy_trinh, $event->trang_thai_quy_trinh, $data['ghi_chu'] ?? null);

        return back()->with('success', 'Đã cấu hình tiêu chí và mức điểm cho sự kiện.');
    }

    public function addParticipant(Request $request, int $id)
    {
        $event = SuKien::findOrFail($id);
        $this->assertCanOperate($event);

        $data = $request->validate([
            'ma_sv' => 'required|exists:sinh_vien,ma_sv',
            'xac_nhan' => 'nullable|boolean',
            'ghi_chu' => 'nullable|string|max:1000',
        ]);
        $student = SinhVien::where('ma_sv', $data['ma_sv'])->firstOrFail();

        ThamGiaSuKien::updateOrCreate(
            ['sk_id' => $event->id, 'sv_id' => $student->id],
            ['xac_nhan' => (bool) ($data['xac_nhan'] ?? false), 'ghi_chu' => $data['ghi_chu'] ?? null]
        );

        return back()->with('success', 'Đã cập nhật người tham gia sự kiện.');
    }

    public function confirmParticipant(Request $request, int $eventId, int $participantId)
    {
        $event = SuKien::findOrFail($eventId);
        $this->assertCanOperate($event);
        $participant = ThamGiaSuKien::where('sk_id', $event->id)->findOrFail($participantId);
        $participant->update([
            'xac_nhan' => $request->boolean('xac_nhan'),
            'ghi_chu' => $request->input('ghi_chu', $participant->ghi_chu),
        ]);

        return back()->with('success', 'Đã cập nhật xác nhận tham gia.');
    }

    public function generateScoreProposals(int $id)
    {
        $event = SuKien::with('thamGias')->findOrFail($id);
        $this->assertCanOperate($event);
        abort_unless(in_array($event->trang_thai_quy_trinh, ['Đã kết thúc', 'Đã tổng kết'], true), 422, 'Chỉ tổng hợp điểm sau khi sự kiện kết thúc.');
        abort_unless($event->dot_id, 422, 'Sự kiện chưa được gắn với đợt đánh giá.');

        $configs = SuKienCauHinhDiem::where('sk_id', $event->id)->get();
        abort_if($configs->isEmpty(), 422, 'Sự kiện chưa có cấu hình điểm.');

        DB::transaction(function () use ($event, $configs) {
            foreach ($event->thamGias->where('xac_nhan', true) as $participant) {
                $sheet = PhieuDanhGia::firstOrCreate(
                    ['dot_id' => $event->dot_id, 'sv_id' => $participant->sv_id],
                    ['trang_thai' => PhieuDanhGia::TRANG_THAI_CHUA_NOP, 'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_TAM_TINH]
                );

                foreach ($configs as $config) {
                    SuKienDiemCongSinhVien::updateOrCreate(
                        ['sk_id' => $event->id, 'sv_id' => $participant->sv_id, 'tieu_chi_id' => $config->tieu_chi_id],
                        [
                            'phieu_id' => $sheet->id,
                            'diem_de_xuat' => min($config->diem_cong, $config->diem_toi_da ?? $config->diem_cong),
                            'trang_thai' => 'Chờ CTSV duyệt',
                            'nguoi_de_xuat' => Auth::id(),
                            'ngay_de_xuat' => now(),
                        ]
                    );
                }
            }
        });

        return back()->with('success', 'Đã lập danh sách đề xuất cộng điểm cho sinh viên được xác nhận tham gia.');
    }

    public function approveScoreProposals(Request $request, int $id)
    {
        abort_unless($this->canReview(), 403);
        $event = SuKien::findOrFail($id);
        $data = $request->validate([
            'hanh_dong' => 'required|in:duyet,tu_choi',
            'ghi_chu' => 'nullable|string|max:1000',
        ]);

        $proposals = SuKienDiemCongSinhVien::where('sk_id', $event->id)
            ->where('trang_thai', 'Chờ CTSV duyệt')
            ->get();
        abort_if($proposals->isEmpty(), 422, 'Không có đề xuất điểm đang chờ duyệt.');

        DB::transaction(function () use ($proposals, $data) {
            foreach ($proposals as $proposal) {
                $sheet = PhieuDanhGia::find($proposal->phieu_id);
                if (! $sheet || $sheet->isLocked()) {
                    continue;
                }

                if ($data['hanh_dong'] === 'tu_choi') {
                    $proposal->update([
                        'trang_thai' => 'Từ chối',
                        'nguoi_duyet_ctsv' => Auth::id(),
                        'ngay_duyet_ctsv' => now(),
                        'ghi_chu' => $data['ghi_chu'] ?? null,
                    ]);

                    continue;
                }

                $approvedScore = (float) $proposal->diem_de_xuat;
                $proposal->update([
                    'diem_duyet' => $approvedScore,
                    'trang_thai' => 'Đã duyệt',
                    'nguoi_duyet_ctsv' => Auth::id(),
                    'ngay_duyet_ctsv' => now(),
                    'ghi_chu' => $data['ghi_chu'] ?? null,
                ]);

                $eventScore = (float) SuKienDiemCongSinhVien::where('phieu_id', $sheet->id)
                    ->where('tieu_chi_id', $proposal->tieu_chi_id)
                    ->where('trang_thai', 'Đã duyệt')
                    ->sum('diem_duyet');
                $maxScore = (float) (DB::table('diem_toi_da')
                    ->where('tc_id', $proposal->tieu_chi_id)
                    ->where('hoc_ky', $sheet->dot?->hoc_ky)
                    ->value('diem_max') ?? 10);
                $eventScore = min($eventScore, $maxScore);

                $detail = ChiTietDanhGia::firstOrCreate(
                    ['phieu_id' => $sheet->id, 'tc_id' => $proposal->tieu_chi_id],
                    ['diem_sv' => 0]
                );
                $detail->update([
                    'diem_su_kien' => $eventScore,
                    'diem_sv' => max((float) $detail->diem_sv, $eventScore),
                ]);
                $sheet->update([
                    'tong_diem_sv' => min(100, (float) ChiTietDanhGia::where('phieu_id', $sheet->id)->sum('diem_sv')),
                ]);
            }
        });

        return back()->with('success', $data['hanh_dong'] === 'duyet' ? 'Đã duyệt và cộng điểm sự kiện vào phiếu.' : 'Đã từ chối các đề xuất điểm sự kiện.');
    }

    private function storeAudiences(int $eventId, array $data): void
    {
        if (! empty($data['doi_tuong_toan_truong'])) {
            $this->addAudience($eventId, 'TOAN_TRUONG');
        }
        foreach ($data['doi_tuong_bo_phan_ids'] ?? [] as $id) {
            $this->addAudience($eventId, 'BO_PHAN', ['bo_phan_id' => $id]);
        }
        foreach ($data['khoa_ids'] ?? [] as $id) {
            $this->addAudience($eventId, 'KHOA', ['khoa_id' => $id]);
        }
        foreach ($data['lop_ids'] ?? [] as $id) {
            $this->addAudience($eventId, 'LOP', ['lop_id' => $id]);
        }
        foreach ($data['khoa_hoc_ids'] ?? [] as $id) {
            $this->addAudience($eventId, 'KHOA_HOC', ['khoa_hoc_id' => $id]);
        }
        foreach ($data['clb_ids'] ?? [] as $id) {
            $this->addAudience($eventId, 'CLB', ['clb_id' => $id]);
        }
    }

    private function addAudience(int $eventId, string $type, array $extra = []): void
    {
        SuKienDoiTuong::create(['sk_id' => $eventId, 'loai_doi_tuong' => $type] + $extra);
    }

    private function log(SuKien $event, string $action, ?string $before, string $after, ?string $note = null): void
    {
        LichSuXuLySuKien::create([
            'sk_id' => $event->id,
            'hanh_dong' => $action,
            'trang_thai_truoc' => $before,
            'trang_thai_sau' => $after,
            'ghi_chu' => $note,
            'thuc_hien_boi' => Auth::id(),
        ]);
    }

    private function assertCanAccess(): void
    {
        abort_unless($this->canReview() || $this->isClubManager(), 403, 'Bạn không có quyền quản lý sự kiện.');
    }

    private function assertCanCreate(): void
    {
        $this->assertCanAccess();
    }

    private function assertCanManage(SuKien $event): void
    {
        abort_unless($this->canReview() || ($event->created_by === Auth::id() && $this->managedClubIds()->contains($event->clb_id)), 403);
    }

    private function assertCanOperate(SuKien $event): void
    {
        $isSupervisor = $event->nguoi_giam_sat_id === Auth::id();
        abort_unless($this->canReview() || $isSupervisor || $event->created_by === Auth::id(), 403);
    }

    private function canReview(): bool
    {
        return in_array(Auth::user()?->role?->ma_role, ['ADMIN', 'CTSV'], true);
    }

    private function isClubManager(): bool
    {
        return $this->managedClubIds()->isNotEmpty();
    }

    private function managedClubIds()
    {
        $studentId = Auth::user()?->sinhVien?->id;
        if (! $studentId) {
            return collect();
        }

        return DB::table('thanh_vien_clb')
            ->where('sv_id', $studentId)
            ->where('trang_thai', true)
            ->whereIn('vai_tro', ['Chủ nhiệm', 'Phó chủ nhiệm', 'Ban chấp hành'])
            ->pluck('clb_id');
    }

    private function availableClubs()
    {
        $query = CauLacBo::where('trang_thai', true)->orderBy('ten_clb');

        if (! $this->canReview()) {
            $query->whereIn('id', $this->managedClubIds());
        }

        return $query->get();
    }

    private function statuses(): array
    {
        return ['Nháp', 'Chờ duyệt', 'Đã duyệt', 'Từ chối', 'Mở đăng ký', 'Đang diễn ra', 'Đã kết thúc', 'Đã tổng kết', 'Đã hủy'];
    }
}
