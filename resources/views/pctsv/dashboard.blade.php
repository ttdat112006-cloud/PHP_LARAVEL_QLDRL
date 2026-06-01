@extends('layouts.portal')

@section('title', 'Phòng Công tác Sinh viên Dashboard')

@section('styles')
<style>
    .pctsv-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .pctsv-info-header {
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-grid {
        display: flex;
        gap: 2.5rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .info-item i {
        font-size: 1.5rem;
        color: var(--success);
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
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .reject-popover {
        display: none;
        background: var(--bg-dark);
        border: 1px solid var(--border-dark);
        padding: 1rem;
        border-radius: 8px;
        position: absolute;
        right: 0;
        z-index: 10;
        width: 250px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
    .reject-popover.active {
        display: block;
    }
</style>
@endsection

@section('content')
<div class="pctsv-container">
    @if(session('success'))
        <div class="glass-panel" style="padding: 1rem; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.1); color: #a7f3d0; border-radius: 12px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <!-- PCTSV Header -->
    <div class="pctsv-info-header glass-panel">
        <div>
            <h2 style="font-weight: 700; font-size: 1.5rem; color: white;">PHÒNG CÔNG TÁC SINH VIÊN PORTAL</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Học kỳ 1 - Năm học 2025-2026</p>
        </div>
        <div class="info-grid">
            <div class="info-item">
                <i class="fa-solid fa-bullhorn"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ $pendingEvents->count() }} Bài đăng</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">SỰ KIỆN CHỜ DUYỆT</div>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ $pendingClaims->count() }} Minh chứng</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">YÊU CẦU CỘNG ĐIỂM</div>
                </div>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-lock-open"></i>
                <div>
                    <div style="font-weight: 700; font-size: 1.1rem;">{{ $pendingSheets->count() }} Phiếu điểm</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">PHIẾU ĐANG CHỜ KHÓA</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Panel -->
    <div class="glass-panel" style="padding: 2rem;">
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('tab-events')"><i class="fa-solid fa-bullhorn"></i> Duyệt bài đăng sự kiện ({{ $pendingEvents->count() }})</button>
            <button class="tab-btn" onclick="switchTab('tab-claims')"><i class="fa-solid fa-circle-check"></i> Duyệt minh chứng ({{ $pendingClaims->count() }})</button>
            <button class="tab-btn" onclick="switchTab('tab-sheets')"><i class="fa-solid fa-lock"></i> Khóa điểm rèn luyện ({{ $pendingSheets->count() }})</button>
            <button class="tab-btn" onclick="switchTab('tab-classes')"><i class="fa-solid fa-school"></i> Quản lý tổng quan lớp</button>
        </div>

        <!-- Tab 1: Approve Event Posts -->
        <div id="tab-events" class="tab-content active">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">Danh sách Bài đăng Sự kiện/Phong trào chờ duyệt</h3>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">Người tạo / BTC</th>
                        <th style="width: 25%;">Tên sự kiện / Nội dung</th>
                        <th style="width: 12%;">Tiêu chí cộng</th>
                        <th style="width: 8%;">Điểm cộng</th>
                        <th style="width: 20%;">Thời gian & Đối tượng</th>
                        <th style="width: 20%;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingEvents as $event)
                        <tr>
                            <td>
                                <strong>{{ $event->donViToChuc->ten_don_vi ?? 'Không rõ' }}</strong>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Mã đơn vị: {{ $event->donViToChuc->ma_don_vi ?? '' }}</div>
                            </td>
                            <td>
                                <strong>{{ $event->ten_su_kien }}</strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">{{ Str::limit($event->mo_ta, 100) }}</div>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: var(--secondary);">{{ $event->tieuChi->ma_tieu_chi ?? '' }}</span>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $event->tieuChi->ten_tieu_chi ?? '' }}</div>
                            </td>
                            <td><strong>+{{ $event->diem_du_kien }}đ</strong></td>
                            <td>
                                <div style="font-size: 0.8rem;"><i class="fa-regular fa-clock"></i> {{ $event->thoi_gian_bat_dau->format('H:i d/m/Y') }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;"><i class="fa-solid fa-users"></i> Lọc đối tượng:
                                    {{ $event->doi_tuong_loc ? 'Có lọc' : 'Tất cả sinh viên' }}
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.25rem; position: relative;">
                                    <form action="/events/{{ $event->id }}/approve" method="POST" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="hanh_dong" value="duyet">
                                        <button type="submit" class="btn-custom btn-success" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;">
                                            <i class="fa-solid fa-check"></i> Phê duyệt đăng
                                        </button>
                                    </form>
                                    
                                    <button class="btn-custom btn-primary" onclick="toggleRejectPopover('{{ $event->id }}')" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">
                                        <i class="fa-solid fa-xmark"></i> Từ chối
                                    </button>

                                    <!-- Reject Popover Form -->
                                    <div id="reject-popover-{{ $event->id }}" class="reject-popover">
                                        <form action="/events/{{ $event->id }}/approve" method="POST">
                                            @csrf
                                            <input type="hidden" name="hanh_dong" value="tu_choi">
                                            <div class="form-group" style="margin-bottom: 0.75rem;">
                                                <label style="font-size: 0.75rem; color: var(--text-muted);">Lý do từ chối:</label>
                                                <textarea name="ly_do_tu_choi" class="form-control" rows="2" style="background-color: var(--bg-dark); font-size: 0.8rem;" required></textarea>
                                            </div>
                                            <div style="display: flex; gap: 0.25rem; justify-content: flex-end;">
                                                <button type="button" class="btn-custom btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="toggleRejectPopover('{{ $event->id }}')">Hủy</button>
                                                <button type="submit" class="btn-custom btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: var(--danger);">Từ chối</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color: var(--text-muted); text-align: center; padding: 2rem;">Không có bài đăng sự kiện nào chờ duyệt.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Approve Claims -->
        <div id="tab-claims" class="tab-content">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">Minh chứng yêu cầu cộng điểm chờ Trường duyệt (Quyết định điểm chính thức)</h3>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">Mã SV / Lớp</th>
                        <th style="width: 20%;">Sinh viên</th>
                        <th style="width: 25%;">Tiêu chí đề nghị</th>
                        <th style="width: 10%;">Đề nghị</th>
                        <th style="width: 15%;">Xem minh chứng</th>
                        <th style="width: 15%;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingClaims as $claim)
                        <tr>
                            <td>
                                <div>{{ $claim->sinhVien->ma_sinh_vien }}</div>
                                <strong>Lớp: {{ $claim->sinhVien->lop->ma_lop }}</strong>
                            </td>
                            <td>{{ $claim->sinhVien->ho_ten }}</td>
                            <td>
                                <strong>{{ $claim->tieuChi->ma_tieu_chi }}</strong> - {{ $claim->tieuChi->ten_tieu_chi }}
                                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.15rem;">Giải trình: {{ $claim->noi_dung_giai_trinh }}</div>
                            </td>
                            <td><strong style="color: var(--success);">+{{ $claim->diem_de_nghi }}đ</strong></td>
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
                                            <i class="fa-solid fa-check"></i> Duyệt cộng
                                        </button>
                                    </form>
                                    <form action="/claims/{{ $claim->id }}/approve" method="POST" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="hanh_dong" value="tu_choi">
                                        <button type="submit" class="btn-custom btn-primary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">
                                            <i class="fa-solid fa-xmark"></i> Bác bỏ
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color: var(--text-muted); text-align: center; padding: 2rem;">Không có yêu cầu cộng điểm nào chờ duyệt cấp PCTSV.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Lock evaluation sheets -->
        <div id="tab-sheets" class="tab-content">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">Phiếu điểm rèn luyện chờ xét duyệt & khóa điểm chính thức</h3>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">Mã SV / Lớp</th>
                        <th style="width: 25%;">Họ và tên</th>
                        <th style="width: 15%;">Tự chấm / Lớp</th>
                        <th style="width: 15%;">Cố vấn duyệt</th>
                        <th style="width: 15%;">Trạng thái</th>
                        <th style="width: 15%;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingSheets as $phieu)
                        <tr>
                            <td>
                                <div>{{ $phieu->sinhVien->ma_sinh_vien }}</div>
                                <strong>Lớp: {{ $phieu->sinhVien->lop->ma_lop }}</strong>
                            </td>
                            <td>{{ $phieu->sinhVien->ho_ten }}</td>
                            <td>{{ $phieu->tong_diem_sinh_vien }}đ / {{ $phieu->tong_diem_lop }}đ</td>
                            <td><strong>{{ $phieu->tong_diem_co_van }}đ</strong></td>
                            <td>
                                <span class="status-badge status-cho-pctsv">
                                    Chờ Trường duyệt
                                </span>
                            </td>
                            <td>
                                <a href="/sheets/{{ $phieu->id }}/review" class="btn-custom btn-success" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                    <i class="fa-solid fa-lock"></i> Duyệt & Khóa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color: var(--text-muted); text-align: center; padding: 2rem;">Không có phiếu điểm rèn luyện nào chờ chốt.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Class monitoring Overview -->
        <div id="tab-classes" class="tab-content">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">Tổng quan Danh sách Lớp toàn trường</h3>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">Mã lớp</th>
                        <th style="width: 25%;">Tên lớp</th>
                        <th style="width: 20%;">Ngành / Khoa</th>
                        <th style="width: 20%;">Hệ đào tạo</th>
                        <th style="width: 20%;">Liên kết xem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lops as $lop)
                        <tr>
                            <td><strong>{{ $lop->ma_lop }}</strong></td>
                            <td>{{ $lop->ten_lop }}</td>
                            <td>
                                <div>{{ $lop->nganh->ten_nganh }}</div>
                                <small style="color: var(--text-muted);">Khoa: {{ $lop->nganh->khoa->ten_khoa }}</small>
                            </td>
                            <td>{{ $lop->heDaoTao->ten_he }}</td>
                            <td>
                                <a href="#" class="btn-custom btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;" onclick="alert('Đang xem dữ liệu thống kê của lớp {{ $lop->ma_lop }}')">
                                    <i class="fa-solid fa-chart-simple"></i> Thống kê
                                </a>
                            </td>
                        </tr>
                    @endforeach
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

    function toggleRejectPopover(eventId) {
        let popover = document.getElementById('reject-popover-' + eventId);
        if (popover.classList.contains('active')) {
            popover.classList.remove('active');
        } else {
            // Close all popovers first
            document.querySelectorAll('.reject-popover').forEach(p => p.classList.remove('active'));
            popover.classList.add('active');
        }
    }
</script>
@endsection
