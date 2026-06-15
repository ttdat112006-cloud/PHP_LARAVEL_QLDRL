@extends('layouts.app')

@section('title', 'Quan ly su kien')
@section('page-title', 'Tao su kien va phan bo doi tuong tham gia')

@section('content')
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Thong tin su kien</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.su_kien.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ma su kien</label>
                            <input type="text" name="ma_sk" value="{{ old('ma_sk') }}" class="form-control @error('ma_sk') is-invalid @enderror" required placeholder="VD: SK001">
                            @error('ma_sk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngay to chuc</label>
                            <input type="date" name="ngay_to_chuc" value="{{ old('ngay_to_chuc') }}" class="form-control @error('ngay_to_chuc') is-invalid @enderror" required>
                            @error('ngay_to_chuc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ten su kien</label>
                        <input type="text" name="ten_sk" value="{{ old('ten_sk') }}" class="form-control @error('ten_sk') is-invalid @enderror" required placeholder="VD: Ngay hoi sinh vien">
                        @error('ten_sk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mo ta</label>
                        <textarea name="mo_ta" class="form-control" rows="3" placeholder="Noi dung, yeu cau tham gia...">{{ old('mo_ta') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label text-secondary small fw-bold">Dia diem</label>
                            <input type="text" name="dia_diem" value="{{ old('dia_diem') }}" class="form-control" placeholder="Hoi truong, san truong...">
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label text-secondary small fw-bold">So luong</label>
                            <input type="number" name="so_luong_tham_gia" value="{{ old('so_luong_tham_gia') }}" class="form-control" min="1">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Trang thai</label>
                        <select name="trang_thai" class="form-select" required>
                            @foreach(['Sắp diễn ra', 'Đang diễn ra', 'Đã kết thúc', 'Hủy'] as $status)
                                <option value="{{ $status }}" @selected(old('trang_thai', 'Sắp diễn ra') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Bo phan to chuc / phoi hop</label>
                        <select name="don_vi_bo_phan_ids[]" class="form-select" multiple size="5">
                            @foreach($boPhans as $boPhan)
                                <option value="{{ $boPhan->id }}" @selected(collect(old('don_vi_bo_phan_ids', []))->contains($boPhan->id))>
                                    {{ $boPhan->ten_bo_phan }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Dong dau tien duoc xem la don vi chinh, cac dong con lai la phoi hop.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Nguoi phu trach</label>
                        <select name="nguoi_phu_trach" class="form-select">
                            <option value="">Chua chon</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('nguoi_phu_trach') == $user->id)>
                                    {{ $user->ho_ten }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="doi_tuong_toan_truong" value="1" id="doiTuongToanTruong" @checked(old('doi_tuong_toan_truong'))>
                            <label class="form-check-label fw-semibold" for="doiTuongToanTruong">Ap dung toan truong</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Bo phan duoc tham gia</label>
                        <select name="doi_tuong_bo_phan_ids[]" class="form-select" multiple size="4">
                            @foreach($boPhans as $boPhan)
                                <option value="{{ $boPhan->id }}" @selected(collect(old('doi_tuong_bo_phan_ids', []))->contains($boPhan->id))>
                                    {{ $boPhan->ten_bo_phan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Khoa duoc tham gia</label>
                        <select name="khoa_ids[]" class="form-select" multiple size="4">
                            @foreach($khoas as $khoa)
                                <option value="{{ $khoa->id }}" @selected(collect(old('khoa_ids', []))->contains($khoa->id))>
                                    {{ $khoa->ten_khoa }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Lop duoc tham gia</label>
                        <select name="lop_ids[]" class="form-select" multiple size="4">
                            @foreach($lops as $lop)
                                <option value="{{ $lop->id }}" @selected(collect(old('lop_ids', []))->contains($lop->id))>
                                    {{ $lop->ten_lop }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Khoa hoc</label>
                            <select name="khoa_hoc_ids[]" class="form-select" multiple size="4">
                                @foreach($khoaHocs as $khoaHoc)
                                    <option value="{{ $khoaHoc->id }}" @selected(collect(old('khoa_hoc_ids', []))->contains($khoaHoc->id))>
                                        {{ $khoaHoc->ten_kh }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">CLB</label>
                            <select name="clb_ids[]" class="form-select" multiple size="4">
                                @foreach($clbs as $clb)
                                    <option value="{{ $clb->id }}" @selected(collect(old('clb_ids', []))->contains($clb->id))>
                                        {{ $clb->ten_clb }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100">Tao su kien</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Danh sach su kien</h5>
                <span class="badge bg-primary-subtle text-primary border">{{ $events->total() }} su kien</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Su kien</th>
                                <th>Ngay / dia diem</th>
                                <th>Don vi to chuc</th>
                                <th>Doi tuong tham gia</th>
                                <th>Trang thai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $event)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $event->ten_sk }}</div>
                                        <div class="small text-muted font-monospace">{{ $event->ma_sk }}</div>
                                        @if($event->so_luong_tham_gia)
                                            <div class="small text-muted">Toi da {{ $event->so_luong_tham_gia }} sinh vien</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $event->ngay_to_chuc ? \Carbon\Carbon::parse($event->ngay_to_chuc)->format('d/m/Y') : 'N/A' }}</div>
                                        <div class="small text-muted">{{ $event->dia_diem ?: 'Chua co dia diem' }}</div>
                                    </td>
                                    <td style="min-width: 180px;">
                                        @forelse($event->donViToChucs as $donVi)
                                            <div class="mb-1">
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $donVi->vai_tro_to_chuc }}</span>
                                                <span class="small">{{ $donVi->boPhan?->ten_bo_phan ?? 'N/A' }}</span>
                                            </div>
                                        @empty
                                            <span class="text-muted small">Chua phan bo</span>
                                        @endforelse
                                    </td>
                                    <td style="min-width: 220px;">
                                        @forelse($event->doiTuongs as $doiTuong)
                                            <span class="badge bg-secondary-subtle text-secondary border mb-1">
                                                {{ $doiTuong->ten_hien_thi }}
                                            </span>
                                        @empty
                                            <span class="text-muted small">Chua co doi tuong</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">{{ $event->trang_thai }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Chua co su kien nao.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-3 px-2">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
