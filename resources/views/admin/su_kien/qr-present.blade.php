@extends('layouts.app')

@section('title', 'QR điểm danh')
@section('page-title', 'Trình chiếu QR điểm danh')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow border-0 text-center">
            <div class="card-body p-5">
                <h2 class="fw-bold">{{ $event->ten_sk }}</h2>
                <p class="text-muted">Mã QR tự đổi sau mỗi 10 giây.</p>
                <div class="d-inline-block bg-white border rounded p-3 my-3">
                    <div id="qrImage" style="width:320px;height:320px"></div>
                </div>
                <div class="progress mb-3" style="height:8px">
                    <div id="qrProgress" class="progress-bar bg-success" style="width:100%"></div>
                </div>
                <div class="fw-bold">Còn <span id="seconds">10</span> giây</div>
                <div id="qrError" class="text-danger mt-2"></div>
                <a href="{{ route('admin.su_kien.attendance.review', $event->id) }}" class="btn btn-outline-primary mt-4">
                    Xem danh sách chờ đối chiếu
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(() => {
    const endpoint = @json(route('admin.su_kien.qr.generate', $event->id));
    const csrf = @json(csrf_token());
    let remaining = 10;

    async function refreshQr() {
        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Không thể tạo QR');
            const qrTarget = document.getElementById('qrImage');
            qrTarget.innerHTML = '';
            new QRCode(qrTarget, {text: data.checkin_url, width: 320, height: 320});
            remaining = data.expires_in;
            document.getElementById('qrError').textContent = '';
        } catch (error) {
            document.getElementById('qrError').textContent = error.message;
        }
    }

    refreshQr();
    setInterval(refreshQr, 10000);
    setInterval(() => {
        remaining = remaining <= 1 ? 10 : remaining - 1;
        document.getElementById('seconds').textContent = remaining;
        document.getElementById('qrProgress').style.width = `${remaining * 10}%`;
    }, 1000);
})();
</script>
@endpush
