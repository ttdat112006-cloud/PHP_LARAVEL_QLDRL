@extends('layouts.app')

@section('title', 'Giám sát điểm danh')
@section('page-title', 'Đối chiếu ảnh điểm danh')

@section('content')
<div class="alert alert-info">
    <strong>{{ $event->ten_sk }}</strong> — Người giám sát phải tự đối chiếu hai ảnh. Hệ thống không tự động nhận diện khuôn mặt.
</div>

@forelse($attendances as $attendance)
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <div class="row align-items-center g-3">
                <div class="col-md-3 text-center">
                    <div class="small text-muted mb-2">Avatar hồ sơ</div>
                    <img src="{{ $attendance->sinhVien?->user?->avatar_url }}" class="img-fluid rounded border" style="max-height:220px" alt="Avatar sinh viên">
                </div>
                <div class="col-md-3 text-center">
                    <div class="small text-muted mb-2">Ảnh chụp tại sự kiện</div>
                    @if($attendance->anh_xac_nhan)
                        <img src="{{ route('admin.su_kien.attendance.photo', $attendance->id) }}" class="img-fluid rounded border" style="max-height:220px" alt="Ảnh xác nhận điểm danh">
                    @else
                        <div class="p-5 bg-light text-muted rounded">Chưa chụp ảnh</div>
                    @endif
                </div>
                <div class="col-md-3">
                    <h5 class="fw-bold">{{ $attendance->sinhVien?->ho_ten }}</h5>
                    <div>MSSV: {{ $attendance->sinhVien?->ma_sv }}</div>
                    <div class="small text-muted mt-2">Quét: {{ $attendance->thoi_gian_quet?->format('d/m/Y H:i:s') }}</div>
                    <div class="small text-muted">Xác nhận: {{ $attendance->thoi_gian_xac_nhan?->format('d/m/Y H:i:s') ?? 'Chưa có' }}</div>
                    <span class="badge bg-secondary mt-2">{{ $attendance->trang_thai_duyet }}</span>
                </div>
                <div class="col-md-3">
                    @if($attendance->trang_thai_duyet === 'Chờ giám sát duyệt')
                        <form action="{{ route('admin.su_kien.attendance.decide', $attendance->id) }}" method="POST">
                            @csrf
                            <textarea name="note" class="form-control mb-2" rows="2" placeholder="Ghi chú đối chiếu"></textarea>
                            <div class="d-grid gap-2">
                                <button name="decision" value="approve" class="btn btn-success">Ảnh phù hợp — xác nhận</button>
                                <button name="decision" value="reject" class="btn btn-outline-danger">Từ chối điểm danh</button>
                            </div>
                        </form>
                    @else
                        <div class="small text-muted">{{ $attendance->ghi_chu_duyet }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card"><div class="card-body text-center py-5 text-muted">Chưa có lượt quét QR.</div></div>
@endforelse

<div class="d-flex justify-content-end">{{ $attendances->links('pagination::bootstrap-5') }}</div>
@endsection
