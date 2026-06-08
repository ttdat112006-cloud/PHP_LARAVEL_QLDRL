@extends('layouts.portal')

@section('title', 'Đánh giá Chi tiết Phiếu điểm')

@section('styles')
<style>
    .review-grid {
        display: grid;
        grid-template-columns: 1fr 3fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .review-grid {
            grid-template-columns: 1fr;
        }
    }

    .student-card {
        padding: 1.5rem;
        height: fit-content;
    }

    .info-list {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid var(--border-dark);
        padding-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .info-lbl {
        color: var(--text-muted);
    }

    .info-val {
        font-weight: 600;
    }

    .criteria-table {
        width: 100%;
        border-collapse: collapse;
    }

    .criteria-table th, .criteria-table td {
        padding: 0.875rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border-dark);
    }

    .criteria-table th {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
    }

    .criteria-row-1 {
        font-weight: 700;
        background: rgba(0, 0, 0, 0.02);
    }

    .criteria-row-2 {
        padding-left: 2rem;
    }

    .score-input {
        width: 80px;
        text-align: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: var(--text-main);
        border-radius: 6px;
        padding: 0.35rem;
        font-weight: 600;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .score-input:focus {
        border-color: var(--primary-light);
        outline: none;
    }

    .badge-role {
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-sys { background: rgba(79, 70, 229, 0.12); color: #4338ca; }
    .badge-stud { background: rgba(6, 182, 212, 0.12); color: #0369a1; }
    .badge-class { background: rgba(245, 158, 11, 0.12); color: #b45309; }
    .badge-adv { background: rgba(168, 85, 247, 0.12); color: #7e22ce; }
    .badge-pctsv { background: rgba(16, 185, 129, 0.12); color: #047857; }
</style>
@endsection

@section('content')
<div class="review-grid">
    <!-- Student details sidebar -->
    <div class="student-card glass-panel">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem; color: var(--text-main);">Thông tin Sinh viên</h3>
        <div class="info-list">
            <div class="info-row">
                <span class="info-lbl">Họ và tên:</span>
                <span class="info-val" style="color: var(--secondary);">{{ $phieu->sinhVien->ho_ten }}</span>
            </div>
            <div class="info-row">
                <span class="info-lbl">Email:</span>
                <span class="info-val" style="word-break: break-all; text-align: right; font-size: 0.85rem;">{{ $phieu->sinhVien->nguoiDung->email ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-lbl">Mã SV:</span>
                <span class="info-val">{{ $phieu->sinhVien->ma_sinh_vien }}</span>
            </div>
            <div class="info-row">
                <span class="info-lbl">Lớp:</span>
                <span class="info-val">{{ $phieu->sinhVien->lop->ma_lop }}</span>
            </div>
            <div class="info-row">
                <span class="info-lbl">Hệ đào tạo:</span>
                <span class="info-val">{{ $phieu->sinhVien->lop->heDaoTao->ten_he }}</span>
            </div>
            <div class="info-row">
                <span class="info-lbl">Khoa:</span>
                <span class="info-val">{{ $phieu->sinhVien->lop->nganh->khoa->ten_khoa }}</span>
            </div>
            <div class="info-row">
                <span class="info-lbl">Trạng thái phiếu:</span>
                <span class="info-val" style="text-transform: uppercase; color: var(--warning);">{{ str_replace('_', ' ', $phieu->trang_thai) }}</span>
            </div>
        </div>

        <div style="margin-top: 2rem;">
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">TỔNG ĐIỂM HIỆN TẠI</div>
            <div style="font-size: 2.25rem; font-weight: 800; color: var(--text-main); display: flex; align-items: baseline; gap: 0.25rem;">
                {{ $phieu->tong_diem_chinh_thuc ?? 0 }}
                <span style="font-size: 0.9rem; font-weight: 400; color: var(--text-muted);">/ 100đ</span>
            </div>
        </div>

        <div style="margin-top: 1.5rem;">
            <a href="javascript:history.back()" class="btn-custom btn-secondary" style="width: 100%; justify-content: center;">
                <i class="fa-solid fa-arrow-left"></i> Quay lại Dashboard
            </a>
        </div>
    </div>

    <!-- Main Sheet review panel -->
    <div class="glass-panel" style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <div>
                <h2 style="font-weight: 700; font-size: 1.35rem;">Phiếu Đánh Giá Chi Tiết Tiêu Chí</h2>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Thành viên thực hiện đánh giá theo quyền hạn vai trò tương ứng.</p>
            </div>
            <div>
                <span class="badge-role badge-adv">Cấp độ đang xử lý: {{ strtoupper($role) }}</span>
            </div>
        </div>

        @php
            $actionUrl = '';
            if ($role === 'monitor') {
                $actionUrl = '/monitor/sheets/' . $phieu->id . '/approve';
            } elseif ($role === 'advisor') {
                $actionUrl = '/teacher/sheets/' . $phieu->id . '/approve';
            } elseif ($role === 'pctsv') {
                $actionUrl = '/pctsv/sheets/' . $phieu->id . '/approve';
            }
        @endphp

        <form action="{{ $actionUrl }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="criteria-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">Mã</th>
                        <th style="width: 47%;">Tên Tiêu Chí</th>
                        <th style="width: 9%;">Điểm gợi ý</th>
                        <th style="width: 9%;">SV tự chấm</th>
                        <th style="width: 9%;">Lớp duyệt</th>
                        <th style="width: 9%;">Cố vấn duyệt</th>
                        <th style="width: 9%;">Trường duyệt</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $tc)
                        @php
                            $detail = $phieu->chiTiets->where('tieu_chi_id', $tc->id)->first();
                            
                            $scoreSys = $detail->diem_he_thong_goi_y ?? 0.00;
                            $scoreSv = $detail->diem_sinh_vien_nhap ?? 0.00;
                            
                            // fallback values
                            $scoreLop = $detail->diem_lop_duyet ?? $scoreSv;
                            $scoreCv = $detail->diem_co_van_duyet ?? $scoreLop;
                            $scorePctsv = $detail->diem_pctsv_duyet ?? $scoreCv;
                        @endphp
                        <tr class="criteria-row-{{ $tc->cap_do }}">
                            <td>{{ $tc->ma_tieu_chi }}</td>
                            <td style="padding-left: {{ ($tc->cap_do - 1) * 1.25 }}rem;">
                                {{ $tc->ten_tieu_chi }}
                                @if($tc->nguon_diem === 'he_thong')
                                    <span class="badge-role badge-sys">Hệ thống</span>
                                @endif
                                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal; margin-top: 0.15rem;">
                                    Tối đa: {{ $tc->diem_toi_da }}đ
                                </div>
                            </td>
                            
                            <!-- Suggestions -->
                            <td style="color: var(--text-muted);">{{ $tc->cap_do > 1 ? $scoreSys : '' }}</td>
                            
                            <!-- Student self-evaluation -->
                            <td style="color: var(--secondary); font-weight: 600;">
                                {{ $tc->cap_do > 1 ? $scoreSv : '' }}
                            </td>
                            
                            <!-- Class/Monitor review -->
                            <td>
                                @if($tc->cap_do > 1)
                                    @if($role === 'monitor' && $tc->nguon_diem !== 'he_thong')
                                        <input type="hidden" name="diem_lop[{{ $loop->index }}][tieu_chi_id]" value="{{ $tc->id }}">
                                        <input type="number" step="0.5" max="{{ $tc->diem_toi_da }}" min="0" 
                                               name="diem_lop[{{ $loop->index }}][score]" value="{{ $scoreLop }}" class="score-input">
                                    @else
                                        <span style="color: var(--warning); font-weight: 600;">{{ $scoreLop }}</span>
                                    @endif
                                @endif
                            </td>

                            <!-- Advisor/Cố vấn review -->
                            <td>
                                @if($tc->cap_do > 1)
                                    @if($role === 'advisor' && $tc->nguon_diem !== 'he_thong')
                                        <input type="hidden" name="diem_covan[{{ $loop->index }}][tieu_chi_id]" value="{{ $tc->id }}">
                                        <input type="number" step="0.5" max="{{ $tc->diem_toi_da }}" min="0" 
                                               name="diem_covan[{{ $loop->index }}][score]" value="{{ $scoreCv }}" class="score-input">
                                    @else
                                        <span style="color: #c084fc; font-weight: 600;">{{ $scoreCv }}</span>
                                    @endif
                                @endif
                            </td>

                            <!-- PCTSV/Trường review -->
                            <td>
                                @if($tc->cap_do > 1)
                                    @if($role === 'pctsv' && $tc->nguon_diem !== 'he_thong')
                                        <input type="hidden" name="diem_pctsv[{{ $loop->index }}][tieu_chi_id]" value="{{ $tc->id }}">
                                        <input type="number" step="0.5" max="{{ $tc->diem_toi_da }}" min="0" 
                                               name="diem_pctsv[{{ $loop->index }}][score]" value="{{ $scorePctsv }}" class="score-input">
                                    @else
                                        <span style="color: var(--success); font-weight: 600;">{{ $scorePctsv }}</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>

            @if($role !== 'guest')
                <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 0.5rem; border-top: 1px solid var(--border-dark); padding-top: 1.5rem;">
                    @if($role === 'monitor')
                        <button type="submit" class="btn-custom btn-primary">
                            <i class="fa-solid fa-gavel"></i> Xác nhận & Chốt điểm cấp Lớp
                        </button>
                    @elseif($role === 'advisor')
                        <button type="submit" class="btn-custom btn-success" style="background: linear-gradient(135deg, #a855f7, #c084fc); box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);">
                            <i class="fa-solid fa-signature"></i> Xác nhận & Chốt điểm Cố vấn
                        </button>
                    @elseif($role === 'pctsv')
                        <button type="submit" class="btn-custom btn-success">
                            <i class="fa-solid fa-lock"></i> Chốt điểm chính thức & Khóa phiếu
                        </button>
                    @endif
                </div>
            @endif
        </form>
    </div>
</div>
@endsection
