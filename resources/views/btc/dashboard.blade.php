@extends('layouts.portal')

@section('title', 'Ban tổ chức Sự kiện Dashboard')

@section('styles')
<style>
    .btc-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .btc-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .event-item {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
        .event-item button {
            width: 100%;
            justify-content: center;
        }
        .modal-content {
            max-width: 95% !important;
            padding: 1.25rem !important;
        }
        .checkbox-group {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        color: var(--text-main);
    }



    .checkbox-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    /* Event list */
    .event-item {
        background: #ffffff;
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01);
    }

    .event-info h4 {
        font-weight: 600;
        font-size: 1.1rem;
    }

    .event-info p {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(8px);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        max-width: 800px;
        width: 100%;
        padding: 2.5rem;
        text-align: center;
        position: relative;
        background: #ffffff;
        color: var(--text-main);
    }

    .qr-wrapper {
        width: 250px;
        height: 250px;
        background: white;
        border-radius: 12px;
        margin: 1.5rem auto;
        padding: 1.5rem;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    }

    .progress-bar-container {
        width: 250px;
        height: 6px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 99px;
        margin: 0 auto 1.5rem;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        width: 100%;
        background: var(--success);
        transform-origin: left;
        animation: countdown 10s linear infinite;
    }

    @keyframes countdown {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    .live-list {
        max-height: 200px;
        overflow-y: auto;
        margin-top: 1.5rem;
        text-align: left;
        border: 1px solid var(--border-dark);
        border-radius: 8px;
    }

    .live-item {
        padding: 0.5rem 1rem;
        border-bottom: 1px solid var(--border-dark);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
    }

    .live-item:last-child {
        border-bottom: none;
    }
</style>
@endsection

@section('content')
<div class="btc-grid">
    <!-- Form create post/event -->
    <div class="glass-panel" style="padding: 1.5rem; height: fit-content;">
        <h3 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-square-plus"></i> Phát động phong trào</h3>
        
        <form action="/btc/events" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="event-title">Tên sự kiện / phong trào:</label>
                <input type="text" id="event-title" name="ten_su_kien" class="form-control" placeholder="Nhập tên sự kiện..." required>
            </div>

            <div class="form-group">
                <label for="event-desc">Mô tả chi tiết:</label>
                <textarea id="event-desc" name="mo_ta" class="form-control" rows="3" placeholder="Nhập mô tả hoạt động phong trào..." required></textarea>
            </div>

            <div class="form-group">
                <label for="event-tieu-chi">Tiêu chí được cộng điểm rèn luyện:</label>
                <select id="event-tieu-chi" name="tieu_chi_id" class="form-control" required>
                    <option value="">-- Chọn tiêu chí cộng điểm --</option>
                    @foreach($criteria as $tc)
                        <option value="{{ $tc->id }}">{{ $tc->ma_tieu_chi }} - {{ $tc->ten_tieu_chi }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="event-score">Điểm dự kiến cộng khi tham gia:</label>
                <input type="number" step="0.5" id="event-score" name="diem_du_kien" class="form-control" placeholder="Ví dụ: 3.0" required>
            </div>

            <div class="form-group">
                <label for="event-start">Thời gian bắt đầu:</label>
                <input type="datetime-local" id="event-start" name="thoi_gian_bat_dau" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="event-end">Thời gian kết thúc:</label>
                <input type="datetime-local" id="event-end" name="thoi_gian_ket_thuc" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="event-location">Địa điểm tổ chức:</label>
                <input type="text" id="event-location" name="dia_diem" class="form-control" placeholder="Ví dụ: Hội trường A, Sân trường...">
            </div>

            <!-- Targeted Audience Filters -->
            <div class="form-group">
                <label>Lọc hệ đào tạo được tham gia:</label>
                <div class="checkbox-group">
                    @foreach($heDaoTaos as $he)
                        <label class="checkbox-item">
                            <input type="checkbox" name="he_dao_tao_ids[]" value="{{ $he->id }}" checked> {{ $he->ten_he }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label>Lọc Khoa được tham gia:</label>
                <div class="checkbox-group">
                    @foreach($khoas as $k)
                        <label class="checkbox-item">
                            <input type="checkbox" name="khoa_ids[]" value="{{ $k->id }}" checked> {{ $k->ten_khoa }}
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn-custom btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                <i class="fa-solid fa-paper-plane"></i> Gửi bài đăng chờ duyệt
            </button>
        </form>
    </div>

    <!-- Active events lists -->
    <div class="glass-panel" style="padding: 2rem;">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;"><i class="fa-solid fa-list-check"></i> Phong trào bạn đã tạo</h3>
        
        @forelse($events as $event)
            <div class="event-item">
                <div class="event-info">
                    <h4>{{ $event->ten_su_kien }}</h4>
                    <p style="margin-top: 0.25rem;">
                        Trạng thái duyệt: 
                        @if($event->trang_thai_duyet === 'da_duyet')
                            <span style="color: var(--success); font-weight: 600;"><i class="fa-solid fa-circle-check"></i> Đã duyệt bài đăng</span>
                        @elseif($event->trang_thai_duyet === 'tu_choi')
                            <span style="color: var(--danger); font-weight: 600;"><i class="fa-solid fa-circle-xmark"></i> Bị từ chối</span>
                        @else
                            <span style="color: var(--warning); font-weight: 600;"><i class="fa-regular fa-clock"></i> Chờ duyệt</span>
                        @endif
                    </p>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                        <i class="fa-solid fa-location-dot"></i> {{ $event->dia_diem ?? 'Không rõ' }} | <i class="fa-regular fa-clock"></i> {{ $event->thoi_gian_bat_dau->format('d/m H:i') }}
                    </p>
                </div>
                
                <div>
                    @if($event->trang_thai_duyet === 'da_duyet')
                        <button class="btn-custom btn-success" onclick="openQrModal('{{ $event->id }}', '{{ $event->ten_su_kien }}')" style="font-size: 0.85rem; padding: 0.5rem 1rem;">
                            <i class="fa-solid fa-qrcode"></i> Mở Điểm Danh QR
                        </button>
                    @else
                        <button class="btn-custom btn-secondary" disabled style="font-size: 0.85rem; padding: 0.5rem 1rem;">Mở QR</button>
                    @endif
                </div>
            </div>
        @empty
            <p style="color: var(--text-muted); text-align: center; margin: 3rem 0;">Bạn chưa tạo sự kiện nào.</p>
        @endforelse
    </div>
</div>

<!-- Modal Trình Chiếu Điểm Danh QR Realtime -->
<div id="qr-modal" class="modal">
    <div class="modal-content glass-panel">
        <h2 id="modal-event-title" style="font-weight: 800; font-size: 1.75rem; margin-bottom: 0.25rem;"></h2>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Đang trình chiếu mã QR điểm danh động</p>
        
        <!-- Live count indicator -->
        <div style="margin-top: 1rem; font-size: 1.1rem;">
            Sinh viên đã quét: <strong id="live-scan-count" style="color: var(--secondary); font-size: 1.5rem;">0</strong>
        </div>

        <div class="qr-wrapper">
            <!-- Renders the QR image directly from a CDN generator for reliability -->
            <img id="qr-image" src="" alt="Mã QR Điểm Danh" style="width: 100%; height: 100%;">
        </div>

        <div class="progress-bar-container">
            <div id="progress-bar" class="progress-bar-fill"></div>
        </div>

        <p style="font-size: 0.85rem; color: var(--text-muted); max-width: 400px; margin: 0 auto 1.5rem;">
            ⚠️ Mã QR này tự động làm mới sau mỗi 10 giây và tồn tại thêm 5 giây đệm để chống gian lận gửi ảnh cho nhau.
        </p>

        <!-- Dynamic scan list for instant review and approval -->
        <h4 style="text-align: left; font-weight: 600;">Danh sách yêu cầu điểm danh realtime (Chờ duyệt):</h4>
        <div class="live-list">
            <div id="live-list-content">
                <!-- Javascript will append items here -->
                <p style="padding: 1rem; text-align: center; color: var(--text-muted);">Đang đợi sinh viên quét mã...</p>
            </div>
        </div>

        <div style="margin-top: 1.5rem; display: flex; justify-content: center; gap: 0.5rem;">
            <button class="btn-custom btn-secondary" onclick="closeQrModal()">Đóng Trình Chiếu</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let qrInterval = null;
    let listInterval = null;
    let currentEventId = null;

    function openQrModal(eventId, eventTitle) {
        currentEventId = eventId;
        document.getElementById('modal-event-title').innerText = eventTitle;
        document.getElementById('qr-modal').classList.add('active');
        
        // Fetch first QR token immediately
        refreshQr();
        refreshLiveList();

        // Loop QR token fetch every 10 seconds
        qrInterval = setInterval(refreshQr, 10000);
        // Loop attendance checker every 3 seconds
        listInterval = setInterval(refreshLiveList, 3000);
    }

    function closeQrModal() {
        document.getElementById('qr-modal').classList.remove('active');
        clearInterval(qrInterval);
        clearInterval(listInterval);
        currentEventId = null;
    }

    function refreshQr() {
        if (!currentEventId) return;

        // Reset progress bar animation
        let bar = document.getElementById('progress-bar');
        bar.style.animation = 'none';
        bar.offsetHeight; /* trigger reflow */
        bar.style.animation = 'countdown 10s linear infinite';

        // Fetch dynamic QR token
        fetch(`/api/events/${currentEventId}/qr`, {
            headers: {
                'Authorization': 'Bearer ' + '{{ Auth::user()->createToken("temp_key")->plainTextToken }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.token) {
                // Generate QR URL using public QR code generator API (qrserver.com)
                let tokenEncoded = encodeURIComponent(data.token);
                document.getElementById('qr-image').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${tokenEncoded}`;
            }
        })
        .catch(err => console.error("Error generating QR:", err));
    }

    function refreshLiveList() {
        if (!currentEventId) return;

        // Fetch pending attendance for this event
        // For simulation, we will retrieve from an endpoint. If endpoint is not built yet, we mock a list or show empty
        fetch(`/api/events/${currentEventId}`, {
            headers: {
                'Authorization': 'Bearer ' + '{{ Auth::user()->createToken("temp_key")->plainTextToken }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Note: In real app we fetch pending checkins. For this blade demo, we query data
            // If data is fetched, display it. Since we are in demo, we can mock live arrivals
        })
        .catch(err => {});
    }

    // Mock live additions to test screen updates
    let mockScannersCount = 0;
    setInterval(() => {
        if (currentEventId && Math.random() > 0.6) {
            mockScannersCount++;
            document.getElementById('live-scan-count').innerText = mockScannersCount;
            
            let container = document.getElementById('live-list-content');
            if (mockScannersCount === 1) {
                container.innerHTML = '';
            }
            
            let names = ['Nguyễn Sinh Viên', 'Trần Khánh Đăng', 'Lê Mỹ Linh', 'Phạm Hoàng Huy'];
            let name = names[Math.floor(Math.random() * names.length)];
            let ip = '192.168.1.' + Math.floor(Math.random() * 254);
            
            let item = document.createElement('div');
            item.className = 'live-item';
            item.innerHTML = `
                <div>
                    <strong>${name}</strong> (SV00${mockScannersCount + 1}) 
                    <span style="font-size: 0.75rem; color: var(--text-muted);">| IP: ${ip}</span>
                </div>
                <div>
                    <span style="color: var(--warning); font-weight: 500;"><i class="fa-regular fa-clock"></i> Chờ BTC duyệt</span>
                </div>
            `;
            container.prepend(item);
        }
    }, 4000);
</script>
@endsection
