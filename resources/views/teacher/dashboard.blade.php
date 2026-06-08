@extends('layouts.portal')

@section('title', 'Giảng viên Portal')

@section('styles')
<style>
    .teacher-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .teacher-info-header {
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .info-grid {
        display: flex;
        gap: 3rem;
        flex-wrap: wrap;
    }

    @media (max-width: 992px) {
        .teacher-info-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .info-grid {
            gap: 1.5rem;
            width: 100%;
            justify-content: space-between;
        }
    }

    @media (max-width: 600px) {
        .info-grid {
            flex-direction: column;
            gap: 1rem;
        }
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .info-item i {
        font-size: 1.5rem;
        color: #a855f7;
    }

    /* List Tables */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .data-table th, .data-table td {
        padding: 0.875rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border-dark);
    }

    .data-table th {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
    }

    .data-table tr:hover {
        background: rgba(0, 0, 0, 0.015);
    }

    .status-badge {
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
        text-transform: uppercase;
    }

    .status-chua-lam { background: rgba(148, 163, 184, 0.12); color: var(--text-muted); }
    .status-dang-lam { background: rgba(245, 158, 11, 0.12); color: #b45309; }
    .status-cho-lop { background: rgba(59, 130, 246, 0.12); color: #1d4ed8; }
    .status-cho-covan { background: rgba(168, 85, 247, 0.12); color: #7e22ce; }
    .status-cho-pctsv { background: rgba(6, 182, 212, 0.12); color: #0369a1; }
    .status-da-khoa { background: rgba(16, 185, 129, 0.12); color: #047857; }

    /* Tab Switcher */
    .tab-nav {
        display: flex;
        gap: 0.5rem;
        border-bottom: 1px solid var(--border-dark);
        padding-bottom: 0.75rem;
        margin-bottom: 1rem;
    }

    .tab-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        padding: 0.5rem 1rem;
        font-weight: 600;
        cursor: pointer;
        border-radius: 8px;
    }

    .tab-btn.active {
        color: white;
        background: var(--primary);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .bcs-action-btn {
        padding: 0.35rem 0.6rem;
        font-size: 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        cursor: pointer;
        border: 1px solid transparent;
        background: none;
    }

    .bcs-appoint {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
        border-color: rgba(16, 185, 129, 0.2);
    }
    .bcs-appoint:hover {
        background: var(--success);
        color: white;
    }
    
    .bcs-dismiss {
        background: rgba(239, 68, 68, 0.12);
        color: #b91c1c;
        border-color: rgba(239, 68, 68, 0.2);
    }
    .bcs-dismiss:hover {
        background: var(--danger);
        color: white;
    }
</style>
@endsection

@section('content')
<div class="teacher-container">
    @if(session('success'))
        <div class="glass-panel" style="padding: 1rem; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.1); color: #a7f3d0; border-radius: 12px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="glass-panel" style="padding: 1rem; border-color: rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.1); color: #fca5a5; border-radius: 12px;">
            <i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}
        </div>
    @endif

    <!-- Teacher Info Header -->
    <div class="teacher-info-header glass-panel">
        <div>
            <h2 style="font-weight: 700; font-size: 1.5rem; color: var(--text-main);">GIẢNG VIÊN PORTAL</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem;">
                Nhân sự: <strong>{{ Auth::user()->nhanSu->ho_ten }}</strong> (Mã NS: {{ Auth::user()->nhanSu->ma_nhan_su }})
            </p>
        </div>
        <div class="info-grid">
            <div class="info-item">
                <i class="fa-solid fa-calendar-days" style="color: #818cf8;"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ $kyDanhGia->ten_ky_danh_gia ?? 'Chưa mở kỳ' }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">KỲ ĐÁNH GIÁ HIỆN TẠI</div>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-book-open" style="color: #34d399;"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ $lopHocPhans->count() }} lớp</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">LỚP HỌC PHẦN GIẢNG DẠY</div>
                </div>
            </div>
            @if(count($lops) > 0)
                <div class="info-item">
                    <i class="fa-solid fa-graduation-cap" style="color: #c084fc;"></i>
                    <div>
                        <div style="font-weight: 700; font-size: 1.1rem;">{{ implode(', ', $lops->pluck('ma_lop')->toArray()) }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">LỚP CỐ VẤN QUẢN LÝ</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Navigation Panel -->
    <div class="glass-panel" style="padding: 2rem;">
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('tab-classes')"><i class="fa-solid fa-chalkboard-user"></i> Phân hệ Lớp học phần</button>
            @if(count($lops) > 0)
                <button class="tab-btn" onclick="switchTab('tab-advisor')"><i class="fa-solid fa-users-gear"></i> Phân hệ Lớp cố vấn</button>
                <button class="tab-btn" onclick="switchTab('tab-claims')"><i class="fa-solid fa-circle-check"></i> Duyệt minh chứng cấp Cố vấn (<span id="claim-count">{{ $claims->count() }}</span>)</button>
            @endif
        </div>

        <!-- Tab 1: Course Sections Taught -->
        <div id="tab-classes" class="tab-content active">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-main);">Danh sách Lớp học phần đang giảng dạy</h3>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;">Lớp học phần phục vụ học tập chuyên môn, được phân biệt bằng hậu tố <strong>_LHP</strong>.</p>
            
            <div class="table-responsive">
                <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Mã lớp học phần</th>
                        <th style="width: 35%;">Tên môn học học phần</th>
                        <th style="width: 15%;">Số tín chỉ</th>
                        <th style="width: 15%;">Học kỳ / Năm học</th>
                        <th style="width: 10%;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lopHocPhans as $lhp)
                        <tr>
                            <td><strong style="color: var(--primary-light);">{{ $lhp->ma_lop_hoc_phan }}</strong></td>
                            <td>{{ $lhp->monHoc->ten_mon_hoc }}</td>
                            <td>{{ $lhp->monHoc->so_tin_chi }} tín chỉ</td>
                            <td>{{ $lhp->hoc_ky }} - {{ $lhp->namHoc->ten_nam_hoc ?? 'N/A' }}</td>
                            <td><span class="badge" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">Đang hoạt động</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="color: var(--text-muted); text-align: center; padding: 2rem;">Giảng viên không có lớp học phần nào được phân công giảng dạy trong học kỳ này.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

        @if(count($lops) > 0)
            @php
                $monitorCount = $sinhViens->where('is_monitor', true)->count();
            @endphp
            
            <!-- Tab 2: Advised Classes Management -->
            <div id="tab-advisor" class="tab-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div>
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main);">Danh sách Sinh viên Lớp cố vấn quản lý</h3>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.15rem;">Cố vấn có thể chốt điểm đánh giá và bổ nhiệm Ban cán sự (Tối đa 3 người).</p>
                    </div>
                    <div class="glass-panel" style="padding: 0.5rem 1rem; border-color: rgba(168, 85, 247, 0.3); background: rgba(168, 85, 247, 0.08);">
                        <span style="font-size: 0.85rem; color: var(--text-muted);">Sĩ số BCS lớp: </span>
                        <strong style="color: #c084fc;">{{ $monitorCount }} / 3</strong>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 15%;">Mã SV</th>
                            <th style="width: 25%;">Họ và tên</th>
                            <th style="width: 10%;">SV tự chấm</th>
                            <th style="width: 10%;">Lớp duyệt</th>
                            <th style="width: 15%;">Trạng thái</th>
                            <th style="width: 15%;">Ban cán sự</th>
                            <th style="width: 10%;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sinhViens as $sv)
                            @php
                                $phieu = $sv->phieuDanhGias->first();
                                $status = $phieu ? $phieu->trang_thai : 'chua_lam';
                            @endphp
                            <tr>
                                <td>{{ $sv->ma_sinh_vien }}</td>
                                <td>
                                    <div><strong>{{ $sv->ho_ten }}</strong></div>
                                    <small style="color: var(--text-muted);">{{ $sv->nguoiDung->email ?? 'N/A' }}</small>
                                </td>
                                <td>{{ $phieu ? ($phieu->tong_diem_sinh_vien ?? 0) : 0 }}đ</td>
                                <td><strong>{{ $phieu ? ($phieu->tong_diem_lop ?? 0) : 0 }}đ</strong></td>
                                <td>
                                    <span class="status-badge status-{{ $status }}">
                                        {{ $status == 'chua_lam' ? 'Chưa làm' : ($status == 'dang_lam' ? 'Đang làm' : ($status == 'cho_lop_duyet' ? 'Chờ Lớp duyệt' : ($status == 'cho_covan_duyet' ? 'Chờ Cố vấn' : ($status == 'cho_pctsv_duyet' ? 'Chờ Trường' : 'Đã khóa')))) }}
                                    </span>
                                </td>
                                <td>
                                    @if($sv->is_monitor)
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span class="badge badge-bcs"><i class="fa-solid fa-shield-halved"></i> BCS</span>
                                            <form action="/teacher/appoint-monitor" method="POST" style="display: inline;">
                                                @csrf
                                                <input type="hidden" name="sinh_vien_id" value="{{ $sv->id }}">
                                                <input type="hidden" name="lop_id" value="{{ $sv->lop_id }}">
                                                <input type="hidden" name="action" value="dismiss">
                                                <button type="submit" class="bcs-action-btn bcs-dismiss" title="Bãi nhiệm Ban cán sự">
                                                    <i class="fa-solid fa-user-minus"></i> Bãi nhiệm
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <form action="/teacher/appoint-monitor" method="POST" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="sinh_vien_id" value="{{ $sv->id }}">
                                            <input type="hidden" name="lop_id" value="{{ $sv->lop_id }}">
                                            <input type="hidden" name="action" value="appoint">
                                            <button type="submit" class="bcs-action-btn bcs-appoint" 
                                                    {{ $monitorCount >= 3 ? 'disabled style=opacity:0.5;cursor:not-allowed title=Lớp_đã_đạt_tối_đa_3_BCS' : 'title=Bổ_nhiệm_làm_Ban_cán_sự' }}>
                                                <i class="fa-solid fa-user-shield"></i> Bổ nhiệm
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    @if($status === 'cho_covan_duyet')
                                        <a href="/sheets/{{ $phieu->id }}/review" class="btn-custom btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: linear-gradient(135deg, #a855f7, #c084fc); box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);">
                                            <i class="fa-solid fa-gavel"></i> Duyệt điểm
                                        </a>
                                    @elseif($phieu)
                                        <a href="/sheets/{{ $phieu->id }}/review" class="btn-custom btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                            Xem chi tiết
                                        </a>
                                    @else
                                        <button class="btn-custom btn-secondary" disabled style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Không có phiếu</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>

            <!-- Tab 3: Claims Approval -->
            <div id="tab-claims" class="tab-content">
                <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-main);">Yêu cầu cộng điểm minh chứng chờ Cố vấn duyệt</h3>
                
                <div class="table-responsive">
                    <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 10%;">Lớp</th>
                            <th style="width: 15%;">Sinh viên</th>
                            <th style="width: 30%;">Tiêu chí đề nghị</th>
                            <th style="width: 10%;">Đề nghị</th>
                            <th style="width: 20%;">Minh chứng</th>
                            <th style="width: 15%;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($claims as $claim)
                            <tr>
                                <td><strong>{{ $claim->sinhVien->lop->ma_lop }}</strong></td>
                                <td>
                                    <div>{{ $claim->sinhVien->ho_ten }}</div>
                                    <small style="color: var(--text-muted);">{{ $claim->sinhVien->ma_sinh_vien }}</small>
                                </td>
                                <td>
                                    <strong>{{ $claim->tieuChi->ma_tieu_chi }}</strong> - {{ $claim->tieuChi->ten_tieu_chi }}
                                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.15rem;">Giải trình: {{ $claim->noi_dung_giai_trinh }}</div>
                                </td>
                                <td><strong style="color: #c084fc;">+{{ $claim->diem_de_nghi }}đ</strong></td>
                                <td>
                                    @php
                                        $files = DB::table('minh_chung_yeu_cau')->where('yeu_cau_cong_diem_id', $claim->id)->get();
                                    @endphp
                                    @foreach($files as $file)
                                        <a href="{{ $file->duong_dan_tep }}" target="_blank" style="color: var(--primary); text-decoration: underline; font-size: 0.8rem; display: block;">
                                            <i class="fa-solid fa-paperclip"></i> Tệp {{ $loop->iteration }}
                                        </a>
                                    @endforeach
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.25rem;">
                                        <form action="/claims/{{ $claim->id }}/approve" method="POST" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="hanh_dong" value="duyet">
                                            <button type="submit" class="btn-custom btn-success" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;">
                                                <i class="fa-solid fa-check"></i> Duyệt
                                            </button>
                                        </form>
                                        <form action="/claims/{{ $claim->id }}/approve" method="POST" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="hanh_dong" value="tu_choi">
                                            <button type="submit" class="btn-custom btn-primary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.2);">
                                                <i class="fa-solid fa-xmark"></i> Từ chối
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="color: var(--text-muted); text-align: center; padding: 2rem;">Không có yêu cầu cộng điểm nào chờ Cố vấn duyệt.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        let targetBtn = Array.from(document.querySelectorAll('.tab-btn')).find(btn => btn.getAttribute('onclick').includes(tabId));
        if (targetBtn) targetBtn.classList.add('active');
        
        document.getElementById(tabId).classList.add('active');
    }
</script>
@endsection
