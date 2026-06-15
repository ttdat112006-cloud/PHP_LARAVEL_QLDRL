@extends('layouts.app')

@section('title', 'Thoi gian khieu nai')
@section('page-title', 'Cau hinh thoi gian khieu nai')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Tao dot khieu nai</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('ctsv.kn.thoi_gian.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Dot danh gia</label>
                        <select name="dot_id" class="form-select" required>
                            @foreach($dots as $dot)
                                <option value="{{ $dot->id }}">{{ $dot->ten_dot }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Bat dau</label>
                        <input type="datetime-local" name="ngay_bat_dau" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ket thuc</label>
                        <input type="datetime-local" name="ngay_ket_thuc" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ghi chu</label>
                        <textarea name="ghi_chu" class="form-control" rows="2"></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Luu thoi gian</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Danh sach thoi gian khieu nai</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Dot</th>
                                <th>Bat dau</th>
                                <th>Ket thuc</th>
                                <th>Trang thai</th>
                                <th>Ghi chu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($windows as $window)
                                <tr>
                                    <td class="ps-4">{{ $window->dot?->ten_dot }}</td>
                                    <td>{{ $window->ngay_bat_dau?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $window->ngay_ket_thuc?->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-secondary-subtle text-secondary border">{{ $window->trang_thai }}</span></td>
                                    <td>{{ $window->ghi_chu }}</td>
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
            {{ $windows->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
