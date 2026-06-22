@extends('layouts.app')

@section('title', 'Báo Cáo Thống Kê')
@section('page-title', 'Báo cáo Thống kê Điểm rèn luyện')

@section('content')
<!-- Filter bar -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('ctsv.bao_cao') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-secondary small fw-bold">Chọn Đợt đánh giá để xem thống kê</label>
                <select name="dot_id" class="form-select" onchange="this.form.submit()">
                    @foreach($dots as $dot)
                        <option value="{{ $dot->id }}" {{ $dotId == $dot->id ? 'selected' : '' }}>{{ $dot->ten_dot }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <a class="btn btn-outline-success px-3 me-2" href="{{ route('ctsv.bao_cao.export', ['dot_id' => $dotId, 'loai' => 'tam_tinh']) }}">
                    <i class="fas fa-file-csv me-2"></i>Xuất tạm tính
                </a>
                <a class="btn btn-success px-3 me-2" href="{{ route('ctsv.bao_cao.export', ['dot_id' => $dotId, 'loai' => 'chinh_thuc']) }}">
                    <i class="fas fa-lock me-2"></i>Xuất chính thức
                </a>
                <button type="button" class="btn btn-outline-success px-4" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>In báo cáo
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table list stats -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="mb-0 fw-bold"><i class="fas fa-chart-pie text-primary me-2"></i>Bảng tổng hợp xếp loại theo Khoa</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="font-size: 0.9rem;">
                <thead>
                    <tr class="table-light">
                        <th class="ps-4" style="width: 20%;">Khoa</th>
                        <th class="text-center" style="width: 10%;">Tổng phiếu</th>
                        <th class="text-center text-success" style="width: 10%;">Xuất sắc</th>
                        <th class="text-center text-primary" style="width: 10%;">Tốt</th>
                        <th class="text-center text-info" style="width: 10%;">Khá</th>
                        <th class="text-center text-warning" style="width: 10%;">Trung bình</th>
                        <th class="text-center text-danger" style="width: 10%;">Yếu</th>
                        <th class="text-center pe-4 font-monospace" style="width: 10%;">ĐTB Cộng</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $grandTotal = 0;
                        $grandXuatSac = 0;
                        $grandTot = 0;
                        $grandKha = 0;
                        $grandTb = 0;
                        $grandYeu = 0;
                    @endphp
                    @forelse($stats as $row)
                        @php
                            $grandTotal += $row->tong_phieu;
                            $grandXuatSac += $row->xuat_sac;
                            $grandTot += $row->tot;
                            $grandKha += $row->kha;
                            $grandTb += $row->trung_binh;
                            $grandYeu += $row->yeu;
                        @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">{{ $row->ten_khoa }}</td>
                            <td class="text-center fw-bold">{{ $row->tong_phieu }}</td>
                            <td class="text-center text-success fw-semibold">{{ $row->xuat_sac }}</td>
                            <td class="text-center text-primary fw-semibold">{{ $row->tot }}</td>
                            <td class="text-center text-info fw-semibold">{{ $row->kha }}</td>
                            <td class="text-center text-warning fw-semibold">{{ $row->trung_binh }}</td>
                            <td class="text-center text-danger fw-semibold">{{ $row->yeu }}</td>
                            <td class="text-center pe-4 fw-bold font-monospace">{{ number_format($row->tb_diem, 1) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-chart-bar fs-2 mb-3"></i>
                                <p class="mb-0">Không có dữ liệu thống kê nào cho đợt này.</p>
                            </td>
                        </tr>
                    @endforelse
                    
                    @if(count($stats) > 0)
                        <tr class="table-info fw-bold border-top">
                            <td class="ps-4">TỔNG TOÀN TRƯỜNG</td>
                            <td class="text-center">{{ $grandTotal }}</td>
                            <td class="text-center text-success">{{ $grandXuatSac }}</td>
                            <td class="text-center text-primary">{{ $grandTot }}</td>
                            <td class="text-center text-info">{{ $grandKha }}</td>
                            <td class="text-center text-warning">{{ $grandTb }}</td>
                            <td class="text-center text-danger">{{ $grandYeu }}</td>
                            <td class="text-center pe-4 font-monospace">
                                @php
                                    $allAvg = $stats->avg('tb_diem');
                                @endphp
                                {{ number_format($allAvg, 1) }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
