@extends('layouts.app')

@section('title', 'Kết quả điểm danh')
@section('page-title', 'Kết quả gửi điểm danh')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-5">
                <i class="fas fa-clock text-warning display-4 mb-3"></i>
                <h4 class="fw-bold">{{ $attendance->trang_thai_duyet }}</h4>
                <p class="text-muted mb-0">Yêu cầu đã được ghi nhận. Người giám sát sẽ đối chiếu ảnh tại chỗ với avatar và đưa ra quyết định cuối cùng.</p>
            </div>
        </div>
    </div>
</div>
@endsection
