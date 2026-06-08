@extends('layouts.portal')

@section('title', 'Sinh viên Dashboard')

@section('styles')
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 3fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .event-card {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
        .event-card form, .event-card button {
            width: 100%;
        }
        .event-card button {
            justify-content: center;
        }
    }

    .profile-card {
        padding: 1.5rem;
        text-align: center;
        height: fit-content;
    }

    .profile-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        margin: 0 auto 1rem;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 2.5rem;
        color: white;
    }

    .stat-box {
        background: rgba(0, 0, 0, 0.02);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1.5rem;
        display: flex;
        justify-content: space-around;
        align-items: center;
    }

    .stat-item {
        text-align: center;
    }

    .stat-val {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--secondary);
    }

    .stat-lbl {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Tab Controls */
    .tab-nav {
        display: flex;
        gap: 0.5rem;
        border-bottom: 1px solid var(--border-dark);
        padding-bottom: 0.75rem;
        margin-bottom: 1.5rem;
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

    /* Event Post Cards */
    .event-card {
        background: #ffffff;
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    }

    .event-details h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .event-details p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
    }

    .event-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        background: rgba(6, 182, 212, 0.15);
        color: var(--secondary);
        border-radius: 6px;
        font-weight: 600;
    }

    /* Scanner Box */
    .scanner-box {
        max-width: 500px;
        margin: 2rem auto;
        padding: 2rem;
        text-align: center;
        border: 2px dashed var(--border-dark);
        border-radius: 16px;
    }

    .camera-placeholder {
        width: 100%;
        height: 250px;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
        font-size: 3rem;
        border: 1px solid var(--border-dark);
        position: relative;
    }

    .scan-overlay {
        position: absolute;
        width: 150px;
        height: 150px;
        border: 2px solid var(--success);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
        border-radius: 8px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(0.95); opacity: 0.5; }
        50% { transform: scale(1.05); opacity: 0.8; }
        100% { transform: scale(0.95); opacity: 0.5; }
    }

    /* Criteria Table */
    .criteria-table {
        width: 100%;
        border-collapse: collapse;
    }

    .criteria-table th, .criteria-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border-dark);
    }

    .criteria-table th {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
    }

    .criteria-table tr:hover {
        background: rgba(0, 0, 0, 0.015);
    }

    .criteria-row-1 {
        font-weight: 700;
        background: rgba(0, 0, 0, 0.02);
    }

    .criteria-row-2 {
        padding-left: 2rem;
    }

    .score-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .badge-auto { background: rgba(79, 70, 229, 0.15); color: var(--primary-light); }
    .badge-manual { background: rgba(16, 185, 129, 0.15); color: var(--success); }

    /* Alert Banner */
    .alert-banner {
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.2);
        color: #fbbf24;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9rem;
    }

    /* Split layout for QR & Claims */
    .qr-grid, .claims-grid {
        display: grid;
        grid-template-columns: 1fr 1.3fr;
        gap: 1.5rem;
        align-items: start;
        margin-top: 1rem;
    }

    @media (max-width: 992px) {
        .qr-grid, .claims-grid {
            grid-template-columns: 1fr;
        }
    }

    /* File upload design */
    .file-upload-wrapper {
        position: relative;
        width: 100%;
        min-height: 120px;
        border: 2px dashed var(--border-dark);
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
        background: rgba(0, 0, 0, 0.005);
        padding: 1rem;
    }

    .file-upload-wrapper:hover {
        border-color: var(--primary-light);
        background: rgba(79, 70, 229, 0.05);
    }

    .file-upload-wrapper input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-icon {
        font-size: 2rem;
        color: var(--text-muted);
    }

    .file-upload-text {
        font-size: 0.85rem;
        color: var(--text-muted);
        text-align: center;
    }

    .file-upload-text strong {
        color: var(--primary-light);
    }

    /* Scan animation */
    .scan-line {
        position: absolute;
        width: 100%;
        height: 2px;
        background: linear-gradient(to right, transparent, var(--success), transparent);
        box-shadow: 0 0 8px var(--success);
        animation: scanAnim 3s linear infinite;
        z-index: 2;
    }

    @keyframes scanAnim {
        0% { top: 0%; }
        50% { top: 100%; }
        100% { top: 0%; }
    }

    /* History panels and lists */
    .history-card {
        background: #ffffff;
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.01);
    }

    .history-card:hover {
        background: #f1f5f9;
        transform: translateY(-2px);
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .status-cho_lop_duyet {
        background: rgba(245, 158, 11, 0.12);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .status-cho_covan_duyet {
        background: rgba(249, 115, 22, 0.12);
        color: #c2410c;
        border: 1px solid rgba(249, 115, 22, 0.2);
    }

    .status-cho_pctsv_duyet {
        background: rgba(168, 85, 247, 0.12);
        color: #7e22ce;
        border: 1px solid rgba(168, 85, 247, 0.2);
    }

    .status-da_duyet {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .status-da_tu_choi {
        background: rgba(239, 68, 68, 0.12);
        color: #b91c1c;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .status-cho_duyet {
        background: rgba(245, 158, 11, 0.12);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .status-tu_choi {
        background: rgba(239, 68, 68, 0.12);
        color: #b91c1c;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
</style>
@endsection

@section('content')
<div class="dashboard-grid">
    <!-- Profile Sidebar -->
    <div class="profile-card glass-panel">
        <div class="profile-img">
            <i class="fa-solid fa-user-astronaut"></i>
        </div>
        <h3>{{ $sinhVien->ho_ten }}</h3>
        
        <div class="info-list" style="margin-top: 1.25rem; text-align: left; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.85rem;">
            <div class="info-row" style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.35rem;">
                <span class="info-lbl" style="color: var(--text-muted); padding-right: 0.5rem;">Email:</span>
                <span class="info-val" style="font-weight: 600; text-align: right; word-break: break-all;">{{ $sinhVien->nguoiDung->email ?? 'N/A' }}</span>
            </div>
            <div class="info-row" style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.35rem;">
                <span class="info-lbl" style="color: var(--text-muted);">Mã SV:</span>
                <span class="info-val" style="font-weight: 600; text-align: right;">{{ $sinhVien->ma_sinh_vien }}</span>
            </div>
            <div class="info-row" style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.35rem;">
                <span class="info-lbl" style="color: var(--text-muted);">Hệ Đào tạo:</span>
                <span class="info-val" style="font-weight: 600; text-align: right;">{{ $sinhVien->lop->heDaoTao->ten_he }}</span>
            </div>
            <div class="info-row" style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.35rem;">
                <span class="info-lbl" style="color: var(--text-muted); padding-right: 0.5rem;">Khoa:</span>
                <span class="info-val" style="font-weight: 600; text-align: right;">{{ $sinhVien->lop->nganh->khoa->ten_khoa ?? 'N/A' }}</span>
            </div>
            <div class="info-row" style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.35rem;">
                <span class="info-lbl" style="color: var(--text-muted);">Lớp:</span>
                <span class="info-val" style="font-weight: 600; text-align: right;">{{ $sinhVien->lop->ma_lop }}</span>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-item">
                <div class="stat-val">{{ $phieu->tong_diem_chinh_thuc ?? 0 }}</div>
                <div class="stat-lbl">ĐIỂM CHÍNH THỨC</div>
            </div>
            <div class="stat-item">
                <div class="stat-val">{{ $phieu->xep_loai ?? 'Chưa xếp loại' }}</div>
                <div class="stat-lbl">XẾP LOẠI</div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-panel glass-panel" style="padding: 2rem;">
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('tab-posts')"><i class="fa-solid fa-newspaper"></i> Bài đăng sự kiện</button>
            <button class="tab-btn" onclick="switchTab('tab-sheet')"><i class="fa-solid fa-file-invoice"></i> Phiếu điểm rèn luyện</button>
            <button class="tab-btn" onclick="switchTab('tab-qr')"><i class="fa-solid fa-qrcode"></i> Điểm danh QR</button>
            <button class="tab-btn" onclick="switchTab('tab-claims')"><i class="fa-solid fa-cloud-arrow-up"></i> Gửi minh chứng</button>
        </div>

        <!-- 1. POSTS TAB -->
        <div id="tab-posts" class="tab-content active">
            <h2 style="margin-bottom: 1rem; font-weight: 700; font-size: 1.35rem;">Phong trào & Hoạt động đang mở</h2>
            
            @forelse($events as $event)
                <div class="event-card">
                    <div class="event-details">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <h3>{{ $event->ten_su_kien }}</h3>
                            <span class="event-badge">{{ $event->tieuChi->ma_tieu_chi ?? '' }}</span>
                        </div>
                        <p><i class="fa-regular fa-clock"></i> Diễn ra: {{ $event->thoi_gian_bat_dau->format('H:i d/m/Y') }} - {{ $event->thoi_gian_ket_thuc->format('H:i d/m/Y') }}</p>
                        <p><i class="fa-solid fa-location-dot"></i> Địa điểm: {{ $event->dia_diem ?? 'Không có' }} | Điểm rèn luyện: <strong>+{{ $event->diem_du_kien }} điểm</strong></p>
                        <p style="color: var(--text-muted); font-size: 0.85rem; max-width: 600px;">{{ $event->mo_ta }}</p>
                    </div>
                    
                    @php
                        $isRegistered = DB::table('dang_ky_su_kien')
                            ->where('su_kien_id', $event->id)
                            ->where('sinh_vien_id', $sinhVien->id)
                            ->exists();
                    @endphp
                    
                    @if($isRegistered)
                        <button class="btn-custom btn-secondary" disabled>
                            <i class="fa-solid fa-circle-check"></i> Đã đăng ký
                        </button>
                    @else
                        <form action="/student/events/{{ $event->id }}/register" method="POST">
                            @csrf
                            <button type="submit" class="btn-custom btn-primary">
                                <i class="fa-solid fa-signature"></i> Đăng ký tham gia
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p style="color: var(--text-muted); text-align: center; margin: 3rem 0;">Hiện chưa có hoạt động nào được phát động.</p>
            @endforelse
        </div>

        <!-- 2. SHEET TAB -->
        <div id="tab-sheet" class="tab-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2 style="font-weight: 700; font-size: 1.35rem;">{{ $kyDanhGia->ten_ky_danh_gia ?? 'Phiếu tự đánh giá học kỳ' }}</h2>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="/student/sync-scores" class="btn-custom btn-secondary">
                        <i class="fa-solid fa-arrows-rotate"></i> Đồng bộ điểm học tập
                    </a>
                </div>
            </div>

            <div class="alert-banner">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    Trạng thái phiếu: <strong>{{ strtoupper($phieu->trang_thai) }}</strong> | Hãy điền điểm tự đánh giá cho các tiêu chí của mình và nhấn "Nộp phiếu" trước hạn chót.
                </div>
            </div>

            <form action="/student/evaluate/submit" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="criteria-table">
                    <thead>
                        <tr>
                            <th style="width: 10%;">Mã</th>
                            <th style="width: 60%;">Tiêu chí đánh giá</th>
                            <th style="width: 15%;">Mốc điểm</th>
                            <th style="width: 15%;">Tự đánh giá</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criteria as $tc)
                            @php
                                $detail = $phieu->chiTiets->where('tieu_chi_id', $tc->id)->first();
                                $scoreVal = $detail ? ($detail->diem_sinh_vien_nhap ?? $detail->diem_he_thong_goi_y ?? 0) : 0;
                            @endphp
                            <tr class="criteria-row-{{ $tc->cap_do }}">
                                <td>{{ $tc->ma_tieu_chi }}</td>
                                <td style="padding-left: {{ ($tc->cap_do - 1) * 1.5 }}rem;">
                                    {{ $tc->ten_tieu_chi }}
                                    @if($tc->nguon_diem === 'he_thong')
                                        <span class="score-badge badge-auto">Hệ thống</span>
                                    @elseif($tc->cho_phep_sinh_vien_tu_khai)
                                        <span class="score-badge badge-manual">Tự khai</span>
                                    @endif
                                </td>
                                <td>Tối đa: {{ $tc->diem_toi_da }}</td>
                                <td>
                                    @if($tc->cap_do > 1)
                                        @if($tc->nguon_diem === 'he_thong')
                                            <!-- Readonly system calculated score -->
                                            <input type="hidden" name="diem_tu_khai[{{ $loop->index }}][tieu_chi_id]" value="{{ $tc->id }}">
                                            <input type="number" name="diem_tu_khai[{{ $loop->index }}][score]" value="{{ $detail->diem_he_thong_goi_y ?? 0 }}" class="form-control" readonly style="width: 80px; text-align: center;">
                                        @else
                                            <input type="hidden" name="diem_tu_khai[{{ $loop->index }}][tieu_chi_id]" value="{{ $tc->id }}">
                                            <input type="number" step="0.5" max="{{ $tc->diem_toi_da }}" min="0" name="diem_tu_khai[{{ $loop->index }}][score]" value="{{ $scoreVal }}" class="form-control" style="width: 80px; text-align: center;" required>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>

                <div style="margin-top: 1.5rem; text-align: right; display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="submit" name="nop_phieu" value="0" class="btn-custom btn-secondary">Lưu nháp</button>
                    <button type="submit" name="nop_phieu" value="1" class="btn-custom btn-success">Nộp phiếu điểm</button>
                </div>
            </form>
        </div>

        <!-- 3. QR CHECK-IN TAB -->
        <div id="tab-qr" class="tab-content">
            <h2 style="margin-bottom: 1rem; font-weight: 700; font-size: 1.35rem;">Điểm danh quét QR Realtime</h2>
            
            <div class="qr-grid">
                <!-- Left: Scanner Simulator -->
                <div class="scanner-box glass-panel" style="margin: 0; width: 100%; max-width: 100%;">
                    <h3 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 0.5rem;"><i class="fa-solid fa-expand"></i> Khung quét QR</h3>
                    <p style="color: var(--text-muted); font-size: 0.825rem; margin-bottom: 1.25rem;">Căn chỉnh camera vào mã QR động do ban tổ chức hiển thị.</p>
                    
                    <div class="camera-placeholder" style="margin-bottom: 1rem;">
                        <i class="fa-solid fa-camera"></i>
                        <div class="scan-overlay"></div>
                        <div class="scan-line"></div>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <p id="location-status" style="font-size: 0.825rem; color: var(--text-muted);"><i class="fa-solid fa-location-crosshairs"></i> Đang lấy toạ độ GPS...</p>
                    </div>

                    <form id="checkin-form" action="/student/checkin" method="POST">
                        @csrf
                        <input type="hidden" id="geo-lat" name="latitude">
                        <input type="hidden" id="geo-lng" name="longitude">
                        
                        <div class="form-group">
                            <label for="qr-token-input" style="font-size: 0.825rem;">Nhập mã Token QR (Scan thủ công):</label>
                            <input type="text" id="qr-token-input" name="token" class="form-control" placeholder="Dán mã token QR tại đây..." required>
                        </div>

                        <button type="submit" class="btn-custom btn-primary" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                            <i class="fa-solid fa-circle-check"></i> Xác nhận điểm danh
                        </button>
                    </form>
                </div>

                <!-- Right: Attendance History -->
                <div class="glass-panel" style="padding: 1.5rem; height: 100%; min-height: 480px; display: flex; flex-direction: column;">
                    <h3 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1rem; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.5rem;">
                        <i class="fa-solid fa-clock-rotate-left"></i> Lịch sử điểm danh sự kiện
                    </h3>
                    
                    <div class="history-list" style="flex: 1; overflow-y: auto; max-height: 430px; padding-right: 0.25rem;">
                        @forelse($attendances as $att)
                            <div class="history-card">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.5rem;">
                                    <h4 style="font-size: 0.95rem; font-weight: 600; line-height: 1.3;">{{ $att->suKien->ten_su_kien }}</h4>
                                    <span class="status-badge status-{{ $att->trang_thai_duyet }}">
                                        @if($att->trang_thai_duyet === 'cho_duyet')
                                            Chờ duyệt
                                        @elseif($att->trang_thai_duyet === 'da_duyet')
                                            Đã duyệt
                                        @elseif($att->trang_thai_duyet === 'tu_choi')
                                            Từ chối
                                        @else
                                            {{ $att->trang_thai_duyet }}
                                        @endif
                                    </span>
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.775rem; color: var(--text-muted);">
                                    <span><i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($att->thoi_gian_diem_danh)->format('H:i d/m/Y') }}</span>
                                    @if($att->diem_thuong > 0)
                                        <span style="color: var(--success); font-weight: 600;"><i class="fa-solid fa-star"></i> Điểm thưởng: +{{ $att->diem_thuong }}</span>
                                    @endif
                                    @if($att->trang_thai_duyet === 'da_duyet')
                                        <span style="color: var(--secondary); font-weight: 600;"><i class="fa-solid fa-circle-plus"></i> Cộng: +{{ $att->suKien->diem_du_kien + $att->diem_thuong }}đ</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; color: var(--text-muted); margin: auto 0; padding: 3rem 0;">
                                <i class="fa-solid fa-qrcode" style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                                <p style="font-size: 0.85rem;">Bạn chưa thực hiện điểm danh sự kiện nào.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. CLAIMS TAB -->
        <div id="tab-claims" class="tab-content">
            <h2 style="margin-bottom: 1rem; font-weight: 700; font-size: 1.35rem;">Gửi yêu cầu cộng điểm minh chứng</h2>
            
            <div class="claims-grid">
                <!-- Left: Claims Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h3 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.5rem;">
                        <i class="fa-solid fa-paper-plane"></i> Tạo yêu cầu mới
                    </h3>
                    
                    <form action="/student/claims" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="ky_danh_gia_id" value="{{ $kyDanhGia->id }}">
                        
                        <div class="form-group">
                            <label for="claim-tieu-chi">Chọn tiêu chí đề xuất cộng điểm:</label>
                            <select id="claim-tieu-chi" name="tieu_chi_id" class="form-control" required>
                                <option value="">-- Chọn tiêu chí --</option>
                                @foreach($criteria->where('cho_phep_sinh_vien_tu_khai', true) as $tc)
                                    <option value="{{ $tc->id }}">{{ $tc->ma_tieu_chi }} - {{ $tc->ten_tieu_chi }} (Tối đa: {{ $tc->diem_toi_da }}đ)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="claim-score">Điểm đề nghị:</label>
                            <input type="number" step="0.5" id="claim-score" name="diem_de_nghi" class="form-control" placeholder="Nhập số điểm cần cộng..." required>
                        </div>

                        <div class="form-group">
                            <label for="claim-desc">Giải trình minh chứng:</label>
                            <textarea id="claim-desc" name="noi_dung_giai_trinh" class="form-control" rows="3" placeholder="Nhập lý do giải trình chi tiết về hoạt động..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Tài liệu minh chứng (Hình ảnh/PDF):</label>
                            <div class="file-upload-wrapper">
                                <input type="file" id="claim-files" name="minh_chung_files[]" multiple required>
                                <div id="upload-text" style="text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.4rem;">
                                    <i class="fa-solid fa-cloud-arrow-up file-upload-icon"></i>
                                    <div class="file-upload-text">Kéo thả hoặc <strong>chọn tệp minh chứng</strong> từ máy tính</div>
                                    <small style="color: var(--text-muted); font-size: 0.75rem;">JPG, PNG, PDF tối đa 5MB</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-custom btn-success" style="width: 100%; justify-content: center; margin-top: 1rem;">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Gửi yêu cầu cộng điểm
                        </button>
                    </form>
                </div>

                <!-- Right: Claims History -->
                <div class="glass-panel" style="padding: 1.5rem; height: 100%; min-height: 520px; display: flex; flex-direction: column;">
                    <h3 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 1rem; border-bottom: 1px solid var(--border-dark); padding-bottom: 0.5rem;">
                        <i class="fa-solid fa-folder-open"></i> Danh sách yêu cầu đã gửi
                    </h3>
                    
                    <div class="history-list" style="flex: 1; overflow-y: auto; max-height: 470px; padding-right: 0.25rem;">
                        @forelse($claims as $claim)
                            <div class="history-card">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.5rem;">
                                    <div style="font-size: 0.8rem; font-weight: 700; color: var(--secondary);">
                                        {{ $claim->tieuChi->ma_tieu_chi }}
                                    </div>
                                    <span class="status-badge status-{{ $claim->trang_thai }}">
                                        @if($claim->trang_thai === 'cho_lop_duyet')
                                            Lớp trưởng duyệt
                                        @elseif($claim->trang_thai === 'cho_covan_duyet')
                                            Cố vấn duyệt
                                        @elseif($claim->trang_thai === 'cho_pctsv_duyet')
                                            CTSV duyệt
                                        @elseif($claim->trang_thai === 'da_duyet')
                                            Đã duyệt
                                        @elseif($claim->trang_thai === 'da_tu_choi')
                                            Từ chối
                                        @else
                                            {{ $claim->trang_thai }}
                                        @endif
                                    </span>
                                </div>
                                <h4 style="font-size: 0.9rem; font-weight: 600; line-height: 1.4; margin-bottom: 0.35rem;">
                                    {{ $claim->tieuChi->ten_tieu_chi }}
                                </h4>
                                <p style="font-size: 0.8rem; color: var(--text-main); margin-bottom: 0.5rem; background: rgba(79, 70, 229, 0.03); padding: 0.5rem 0.75rem; border-radius: 6px; border: 1px solid var(--border-dark); border-left: 4px solid var(--primary-light);">
                                    {{ $claim->noi_dung_giai_trinh }}
                                </p>
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; font-size: 0.775rem; color: var(--text-muted);">
                                    <div style="display: flex; gap: 0.75rem;">
                                        <span><i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($claim->ngay_gui)->format('d/m/Y') }}</span>
                                        <span><i class="fa-solid fa-paperclip"></i> {{ count($claim->files) }} file đính kèm</span>
                                    </div>
                                    <div style="font-weight: 700; font-size: 0.875rem; color: var(--success);">
                                        +{{ $claim->diem_de_nghi }} điểm
                                    </div>
                                </div>
                                
                                @if(count($claim->files) > 0)
                                    <div style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px dashed var(--border-dark); display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                        @foreach($claim->files as $file)
                                            <a href="{{ $file->duong_dan_tep }}" target="_blank" class="btn-custom" style="padding: 0.2rem 0.5rem; font-size: 0.725rem; background: #ffffff; border: 1px solid var(--border-dark); border-radius: 4px; gap: 0.25rem; color: var(--text-main); text-decoration: none; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                                <i class="fa-solid fa-file-pdf" style="color: #ef4444;"></i>
                                                <span style="max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--text-main);">{{ $file->ten_tep }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div style="text-align: center; color: var(--text-muted); margin: auto 0; padding: 3rem 0;">
                                <i class="fa-solid fa-folder-open" style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                                <p style="font-size: 0.85rem;">Bạn chưa gửi yêu cầu cộng điểm minh chứng nào.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
        // Remove active class from all buttons and tabs
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        // Find triggering button
        let targetBtn = Array.from(document.querySelectorAll('.tab-btn')).find(btn => btn.getAttribute('onclick').includes(tabId));
        if (targetBtn) targetBtn.classList.add('active');
        
        // Show target tab content
        document.getElementById(tabId).classList.add('active');
    }

    // Capture geolocation coordinates
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            position => {
                document.getElementById('geo-lat').value = position.coords.latitude;
                document.getElementById('geo-lng').value = position.coords.longitude;
                document.getElementById('location-status').innerHTML = `<i class="fa-solid fa-location-dot" style="color: var(--success);"></i> Đã định vị toạ độ GPS thành công!`;
            },
            error => {
                document.getElementById('location-status').innerHTML = `<i class="fa-solid fa-triangle-exclamation" style="color: var(--warning);"></i> Không thể lấy toạ độ GPS (Trình duyệt từ chối hoặc không được hỗ trợ).`;
            }
        );
    }

    // File selection listener for custom uploader
    var fileInput = document.getElementById('claim-files');
    var uploadText = document.getElementById('upload-text');
    if (fileInput && uploadText) {
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                var fileNames = [];
                for (var i = 0; i < this.files.length; i++) {
                    fileNames.push(this.files[i].name);
                }
                uploadText.innerHTML = '<i class="fa-solid fa-file-circle-check" style="font-size: 2rem; color: var(--success);"></i><div class="file-upload-text">Đã chọn <strong>' + this.files.length + ' tệp</strong>:</div><div style="font-size: 0.75rem; color: var(--text-main); font-weight: 500; text-align: center; max-width: 100%; word-break: break-all; padding: 0 0.5rem;">' + fileNames.join(', ') + '</div>';
            } else {
                uploadText.innerHTML = '<i class="fa-solid fa-cloud-arrow-up file-upload-icon"></i><div class="file-upload-text">Kéo thả hoặc <strong>chọn tệp minh chứng</strong> từ máy tính</div><small style="color: var(--text-muted); font-size: 0.75rem;">JPG, PNG, PDF tối đa 5MB</small>';
            }
        });
    }
</script>
@endsection
