@extends('layouts.app')

@section('title', 'Xác nhận điểm danh')
@section('page-title', 'Xác nhận điểm danh sự kiện')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold">{{ $event->ten_sk }}</h4>
                <p class="text-muted">Bạn đã quét QR hợp lệ. Hãy chụp ảnh tại chỗ trong vòng 60 giây để gửi người giám sát xác nhận.</p>

                <div class="alert alert-warning small">
                    Ảnh chỉ dùng để người giám sát đối chiếu thủ công với avatar tài khoản. Hệ thống không tự động nhận diện khuôn mặt.
                </div>

                <video id="camera" class="w-100 rounded bg-dark mb-3" style="max-height:420px" autoplay playsinline></video>
                <canvas id="snapshot" class="d-none"></canvas>
                <img id="preview" class="w-100 rounded d-none mb-3" alt="Ảnh xác nhận">

                <form id="attendanceForm" action="{{ route('student.qr.confirm', $attendance->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label fw-bold">Ảnh xác nhận (có thể dùng camera bên dưới hoặc camera hệ thống)</label>
                    <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png" capture="user" class="form-control mb-3" required>
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="consent" value="1" id="consent" required>
                        <label class="form-check-label" for="consent">Tôi đồng ý chụp và gửi ảnh để xác nhận điểm danh sự kiện này.</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" id="captureButton" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-camera me-2"></i>Chụp ảnh
                        </button>
                        <button type="submit" id="submitButton" class="btn btn-success flex-grow-1" disabled>
                            Xác nhận điểm danh
                        </button>
                    </div>
                    <div class="text-center text-danger fw-bold mt-3">Còn <span id="countdown">60</span> giây</div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const video = document.getElementById('camera');
    const canvas = document.getElementById('snapshot');
    const preview = document.getElementById('preview');
    const photoInput = document.getElementById('photoInput');
    const submitButton = document.getElementById('submitButton');
    const captureButton = document.getElementById('captureButton');
    let stream;
    let remaining = Math.max(0, {{ now()->diffInSeconds($attendance->han_xac_nhan, false) }});

    navigator.mediaDevices.getUserMedia({video: {facingMode: 'user'}, audio: false})
        .then(value => {
            stream = value;
            video.srcObject = value;
        })
        .catch(() => alert('Không thể mở camera. Hãy cấp quyền camera và tải lại trang.'));

    navigator.geolocation?.getCurrentPosition(position => {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
    });

    photoInput.addEventListener('change', () => {
        if (photoInput.files[0]) {
            preview.src = URL.createObjectURL(photoInput.files[0]);
            preview.classList.remove('d-none');
            submitButton.disabled = false;
        }
    });

    captureButton.addEventListener('click', () => {
        if (!video.videoWidth) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob(blob => {
            const file = new File([blob], 'attendance.jpg', {type: 'image/jpeg'});
            const transfer = new DataTransfer();
            transfer.items.add(file);
            photoInput.files = transfer.files;
            preview.src = URL.createObjectURL(blob);
            preview.classList.remove('d-none');
            video.classList.add('d-none');
            submitButton.disabled = false;
        }, 'image/jpeg', 0.88);
    });

    const timer = setInterval(() => {
        remaining--;
        document.getElementById('countdown').textContent = Math.max(remaining, 0);
        if (remaining <= 0) {
            clearInterval(timer);
            captureButton.disabled = true;
            submitButton.disabled = true;
            stream?.getTracks().forEach(track => track.stop());
        }
    }, 1000);
})();
</script>
@endpush
