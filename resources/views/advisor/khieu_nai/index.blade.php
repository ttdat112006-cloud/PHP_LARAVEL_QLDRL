@extends('layouts.app')

@section('title', 'Khiếu Nại Lớp')
@section('page-title', 'Khiếu nại của Lớp phụ trách')

@section('content')
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead>
                    <tr class="table-light">
                        <th class="ps-4">Học sinh / Lớp</th>
                        <th>Đợt đánh giá</th>
                        <th>Nội dung khiếu nại</th>
                        <th>Điểm đề xuất</th>
                        <th>Trạng thái</th>
                        <th class="pe-4">Ngày gửi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kns as $kn)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $kn->sinhVien->ho_ten ?? 'N/A' }}</div>
                                <div class="small text-muted">Mã: {{ $kn->sinhVien->ma_sinh_vien ?? 'N/A' }} (Lớp: {{ $kn->sinhVien->lop->ma_lop ?? 'N/A' }})</div>
                            </td>
                            <td>{{ $kn->phieu->dot->ten_dot ?? 'N/A' }}</td>
                            <td class="text-wrap text-secondary" style="max-width: 300px;">{{ $kn->noi_dung }}</td>
                            <td><span class="badge bg-light text-primary border fw-bold">{{ $kn->diem_de_nghi ?? $kn->diem_de_nghi_thay_doi ?? 0 }}đ</span></td>
                            <td>
                                @if($kn->trang_thai === 'Chờ xử lý')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chờ xử lý</span>
                                @elseif($kn->trang_thai === 'Đang xử lý')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">Đang xử lý</span>
                                @elseif($kn->trang_thai === 'Đã giải quyết')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Đã giải quyết</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Từ chối</span>
                                @endif
                            </td>
                            <td class="pe-4 text-muted small">{{ \Carbon\Carbon::parse($kn->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Không có khiếu nại nào từ các lớp phụ trách.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $kns->links('pagination::bootstrap-5') }}
</div>
@endsection
