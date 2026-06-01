@extends('layouts.portal')

@section('title', 'Cố vấn Học tập Dashboard')

@section('styles')
<style>
    .advisor-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .advisor-info-header {
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-grid {
        display: flex;
        gap: 3rem;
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
        background: rgba(255, 255, 255, 0.01);
    }

    .status-badge {
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
        text-transform: uppercase;
    }

    .status-chua-lam { background: rgba(148, 163, 184, 0.15); color: var(--text-muted); }
    .status-dang-lam { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
    .status-cho-lop { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
    .status-cho-covan { background: rgba(168, 85, 247, 0.15); color: #c084fc; }
    .status-cho-pctsv { background: rgba(6, 182, 212, 0.15); color: var(--secondary); }
    .status-da-khoa { background: rgba(16, 185, 129, 0.15); color: var(--success); }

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
        background: rgba(168, 85, 247, 0.2);
        border: 1px solid rgba(168, 85, 247, 0.3);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }
</style>
@endsection

@section('content')
<div class="advisor-container">
    @if(session('success'))
        <div class="glass-panel" style="padding: 1rem; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.1); color: #a7f3d0; border-radius: 12px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Advisor Info Header -->
    <div class="advisor-info-header glass-panel">
        <div>
            <h2 style="font-weight: 700; font-size: 1.5rem; color: white;">CỐ VẤN HỌC TẬP PORTAL</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Danh sách lớp quản lý: 
                <strong>{{ implode(', ', $lops->pluck('ma_lop')->toArray()) }}</strong>
            </p>
        </div>
        <div class="info-grid">
            <div class="info-item">
                <i class="fa-solid fa-calendar-days"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ $kyDanhGia->ten_ky_danh_gia ?? 'Chưa mở kỳ' }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">KỲ ĐÁNH GIÁ HIỆN TẠI</div>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-graduation-cap"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ count($sinhViens) }} SV</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">TỔNG SỐ SINH VIÊN</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Panel -->
    <div class="glass-panel" style="padding: 2rem;">
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('tab-students')"><i class="fa-solid fa-users"></i> Quản lý lớp cố vấn</button>
            <button class="tab-btn" onclick="switchTab('tab-claims')"><i class="fa-solid fa-circle-check"></i> Duyệt minh chứng cấp Cố vấn (<span id="claim-count">{{ $claims->count() }}</span>)</button>
        </div>

        <!-- Tab 1: Students sheets list -->
        <div id="tab-students" class="tab-content active">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">Danh sách Sinh viên các lớp quản lý</h3>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">Lớp</th>
                        <th style="width: 15%;">Mã SV</th>
                        <th style="width: 23%;">Họ và tên</th>
                        <th style="width: 10%;">SV tự chấm</th>
                        <th style="width: 10%;">Lớp duyệt</th>
                        <th style="width: 15%;">Trạng thái</th>
                        <th style="width: 15%;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sinhViens as $sv)
                        @php
                            $phieu = $sv->phieuDanhGias->first();
                            $status = $phieu ? $phieu->trang_thai : 'chua_lam';
                        @endphp
                        <tr>
                            <td><strong>{{ $sv->lop->ma_lop }}</strong></td>
                            <td>{{ $sv->ma_sinh_vien }}</td>
                            <td>{{ $sv->ho_ten }}</td>
                            <td>{{ $phieu ? ($phieu->tong_diem_sinh_vien ?? 0) : 0 }}đ</td>
                            <td><strong>{{ $phieu ? ($phieu->tong_diem_lop ?? 0) : 0 }}đ</strong></td>
                            <td>
                                <span class="status-badge status-{{ $status }}">
                                    {{ $status == 'chua_lam' ? 'Chưa làm' : ($status == 'dang_lam' ? 'Đang làm' : ($status == 'cho_lop_duyet' ? 'Chờ Lớp duyệt' : ($status == 'cho_covan_duyet' ? 'Chờ Cố vấn' : ($status == 'cho_pctsv_duyet' ? 'Chờ Trường' : 'Đã khóa')))) }}
                                </span>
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

        <!-- Tab 2: Claims review list -->
        <div id="tab-claims" class="tab-content">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">Yêu cầu cộng điểm minh chứng chờ Cố vấn duyệt</h3>
            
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
                                    <a href="{{ $file->duong_dan_tep }}" target="_blank" style="color: var(--primary-light); text-decoration: underline; font-size: 0.8rem; display: block;">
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
                                        <button type="submit" class="btn-custom btn-primary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">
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
