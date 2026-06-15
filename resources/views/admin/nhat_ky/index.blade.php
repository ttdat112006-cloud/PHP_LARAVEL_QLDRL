@extends('layouts.app')

@section('title', 'Nhật ký hệ thống')
@section('page-title', 'Nhật ký hoạt động của Hệ thống')

@section('content')
<!-- Filter bar -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('admin.nhat_ky') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label text-secondary small fw-bold">Lọc theo Module</label>
                <select name="module" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="AUTH" {{ request('module') === 'AUTH' ? 'selected' : '' }}>AUTH</option>
                    <option value="USER" {{ request('module') === 'USER' ? 'selected' : '' }}>USER</option>
                    <option value="DIEM" {{ request('module') === 'DIEM' ? 'selected' : '' }}>DIEM</option>
                    <option value="SYSTEM" {{ request('module') === 'SYSTEM' ? 'selected' : '' }}>SYSTEM</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label text-secondary small fw-bold">Lọc theo Hành động</label>
                <select name="hanh_dong" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="LOGIN" {{ request('hanh_dong') === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                    <option value="LOGOUT" {{ request('hanh_dong') === 'LOGOUT' ? 'selected' : '' }}>LOGOUT</option>
                    <option value="CREATE" {{ request('hanh_dong') === 'CREATE' ? 'selected' : '' }}>CREATE</option>
                    <option value="UPDATE" {{ request('hanh_dong') === 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                    <option value="DELETE" {{ request('hanh_dong') === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary px-4 me-2">Lọc</button>
                <a href="{{ route('admin.nhat_ky') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- List logs -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead>
                    <tr class="table-light">
                        <th class="ps-4">Tài khoản</th>
                        <th>Hành động</th>
                        <th>Phân hệ (Module)</th>
                        <th>Nội dung hoạt động</th>
                        <th>Địa chỉ IP</th>
                        <th class="pe-4">Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">{{ $log->user->username ?? 'Hệ thống' }}</td>
                            <td>
                                <span class="badge {{ $log->hanh_dong === 'LOGIN' ? 'bg-success' : ($log->hanh_dong === 'DELETE' ? 'bg-danger' : 'bg-primary') }}">
                                    {{ $log->hanh_dong }}
                                </span>
                            </td>
                            <td class="font-monospace text-muted small">{{ $log->module }}</td>
                            <td class="text-wrap" style="max-width: 350px;">{{ $log->mo_ta }}</td>
                            <td class="font-monospace text-muted">{{ $log->ip_address }}</td>
                            <td class="pe-4 text-muted">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Không tìm thấy hoạt động nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $logs->links('pagination::bootstrap-5') }}
</div>
@endsection
