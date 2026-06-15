@extends('layouts.app')

@section('title', 'Tạo tài khoản')
@section('page-title', 'Thêm Tài Khoản Mới')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px; max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Tên đăng nhập (Username)</label>
                <input type="text" name="username" class="form-control" placeholder="Nhập username..." required value="{{ old('username') }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Nhập email..." required value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Họ và tên</label>
                <input type="text" name="ho_ten" class="form-control" placeholder="Nhập họ và tên..." required value="{{ old('ho_ten') }}">
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Mật khẩu</label>
                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)..." required>
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Vai trò</label>
                <select name="role_id" class="form-select" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->ten_role }} ({{ $role->ma_role }})</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Hủy</a>
                <button type="submit" class="btn btn-primary px-4">Lưu tài khoản</button>
            </div>
        </form>
    </div>
</div>
@endsection
