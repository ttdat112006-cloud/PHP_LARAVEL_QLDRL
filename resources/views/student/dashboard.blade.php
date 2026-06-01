@extends('layouts.portal')

@section('title', 'Sinh viên Dashboard')

@section('styles')
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 3fr;
        gap: 1.5rem;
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
        background: rgba(255, 255, 255, 0.03);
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
        background: rgba(79, 70, 229, 0.2);
        border: 1px solid rgba(79, 70, 229, 0.3);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* Event Post Cards */
    .event-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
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
        background: rgba(255, 255, 255, 0.01);
    }

    .criteria-row-1 {
        font-weight: 700;
        background: rgba(255, 255, 255, 0.02);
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
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.25rem;">MSV: {{ $sinhVien->ma_sinh_vien }}</p>
        <p style="font-size: 0.9rem; margin-top: 0.5rem; font-weight: 500;">Lớp: {{ $sinhVien->lop->ma_lop }}</p>
        <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $sinhVien->lop->nganh->ten_nganh }}</p>
        <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $sinhVien->lop->heDaoTao->ten_he }}</p>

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
                <h2 style="font-weight: 700; font-size: 1.35rem;">Phiếu tự đánh giá học kỳ</h2>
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

                <div style="margin-top: 1.5rem; text-align: right; display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="submit" name="nop_phieu" value="0" class="btn-custom btn-secondary">Lưu nháp</button>
                    <button type="submit" name="nop_phieu" value="1" class="btn-custom btn-success">Nộp phiếu điểm</button>
                </div>
            </form>
        </div>

        <!-- 3. QR CHECK-IN TAB -->
        <div id="tab-qr" class="tab-content">
            <h2 style="margin-bottom: 1rem; font-weight: 700; font-size: 1.35rem;">Điểm danh quét QR Realtime</h2>
            
            <div class="scanner-box glass-panel">
                <h3>Vị trí quét mã QR</h3>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;">Hãy căn chỉnh máy ảnh của trình duyệt vào mã QR động hiển thị trên máy chiếu của BTC.</p>
                
                <div class="camera-placeholder">
                    <i class="fa-solid fa-camera"></i>
                    <div class="scan-overlay"></div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <p id="location-status" style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-solid fa-location-crosshairs"></i> Đang lấy toạ độ GPS...</p>
                </div>

                <form id="checkin-form" action="/student/checkin" method="POST">
                    @csrf
                    <input type="hidden" id="geo-lat" name="latitude">
                    <input type="hidden" id="geo-lng" name="longitude">
                    
                    <div class="form-group" style="text-align: left;">
                        <label for="qr-token-input">Nhập Token QR (Dành cho kiểm thử/Scan thủ công):</label>
                        <input type="text" id="qr-token-input" name="token" class="form-control" placeholder="Nhập chuỗi token từ mã QR..." required>
                    </div>

                    <button type="submit" class="btn-custom btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fa-solid fa-circle-check"></i> Xác nhận điểm danh
                    </button>
                </form>
            </div>
        </div>

        <!-- 4. CLAIMS TAB -->
        <div id="tab-claims" class="tab-content">
            <h2 style="margin-bottom: 1rem; font-weight: 700; font-size: 1.35rem;">Gửi yêu cầu cộng điểm minh chứng</h2>
            
            <div class="glass-panel" style="padding: 1.5rem; max-width: 600px; margin: 0 auto;">
                <form action="/student/claims" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="claim-tieu-chi">Chọn tiêu chí đề xuất cộng điểm:</label>
                        <select id="claim-tieu-chi" name="tieu_chi_id" class="form-control" style="background-color: var(--bg-dark);" required>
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
                        <textarea id="claim-desc" name="noi_dung_giai_trinh" class="form-control" rows="4" placeholder="Nhập lý do giải trình chi tiết về hoạt động..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="claim-files">Đính kèm tài liệu minh chứng (Hình ảnh/PDF):</label>
                        <input type="file" id="claim-files" name="minh_chung_files[]" class="form-control" multiple required>
                        <small style="color: var(--text-muted); display: block; margin-top: 0.25rem;">Bạn có thể chọn nhiều file cùng lúc. Định dạng: JPG, PNG, PDF tối đa 5MB.</small>
                    </div>

                    <button type="submit" class="btn-custom btn-success" style="width: 100%; justify-content: center; margin-top: 1rem;">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Gửi yêu cầu cộng điểm
                    </button>
                </form>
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
</script>
@endsection
