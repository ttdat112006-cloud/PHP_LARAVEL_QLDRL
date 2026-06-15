@extends('layouts.app')

@section('title', 'Cau hinh xep loai')
@section('page-title', 'Cau hinh xep loai theo nam hoc')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Them / cap nhat nguong</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.xep_loai.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Nam hoc</label>
                        <select name="nam_hoc_id" class="form-select" required>
                            @foreach($namHocs as $namHoc)
                                <option value="{{ $namHoc->id }}">{{ $namHoc->ten_nam_hoc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Xep loai</label>
                        <select name="xep_loai" class="form-select" required>
                            <option>Xuất sắc</option>
                            <option>Tốt</option>
                            <option>Khá</option>
                            <option>Trung bình</option>
                            <option>Yếu</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Diem tu</label>
                            <input type="number" name="diem_tu" class="form-control" min="0" max="100" step="0.01" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Diem den</label>
                            <input type="number" name="diem_den" class="form-control" min="0" max="100" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ghi chu</label>
                        <textarea name="ghi_chu" class="form-control" rows="2"></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Luu cau hinh</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Danh sach cau hinh</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Nam hoc</th>
                                <th>Xep loai</th>
                                <th>Diem tu</th>
                                <th>Diem den</th>
                                <th>Ghi chu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($configs as $config)
                                <tr>
                                    <td class="ps-4">{{ $config->namHoc?->ten_nam_hoc }}</td>
                                    <td><span class="badge bg-primary-subtle text-primary border">{{ $config->xep_loai }}</span></td>
                                    <td>{{ number_format($config->diem_tu, 2) }}</td>
                                    <td>{{ number_format($config->diem_den, 2) }}</td>
                                    <td>{{ $config->ghi_chu }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Chua co cau hinh.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3 px-2">
            {{ $configs->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
