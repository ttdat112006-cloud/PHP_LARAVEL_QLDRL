@extends('layouts.portal')

@section('title', 'Đăng nhập')

@section('styles')
<style>
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
    }

    .login-card {
        width: 100%;
        max-width: 450px;
        padding: 2.5rem;
    }

    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #818cf8, #34d399);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .login-header p {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        color: var(--text-main);
    }



    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.75rem;
        font-size: 0.85rem;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .remember-me input {
        cursor: pointer;
    }

    .forgot-link {
        color: var(--primary-light);
        text-decoration: none;
        font-weight: 500;
    }

    .forgot-link:hover {
        text-decoration: underline;
    }

    .btn-submit {
        width: 100%;
        justify-content: center;
        padding: 0.875rem;
        font-size: 1rem;
    }

    .error-msg {
        color: #f87171;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }

    .credential-hint {
        margin-top: 2rem;
        background: rgba(79, 70, 229, 0.04);
        border: 1px solid rgba(79, 70, 229, 0.15);
        border-radius: 10px;
        padding: 1rem;
        font-size: 0.8rem;
    }

    .credential-hint h4 {
        margin-bottom: 0.5rem;
        color: var(--text-main);
    }

    .credential-hint ul {
        list-style: none;
        padding-left: 0;
    }

    .credential-hint li {
        margin-bottom: 0.25rem;
        color: var(--text-muted);
        cursor: pointer;
    }

    .credential-hint li span {
        color: var(--primary-light);
        text-decoration: underline;
    }
</style>
@endsection

@section('content')
<div class="login-container">
    <div class="login-card glass-panel">
        <div class="login-header">
            <h2>CỔNG ĐĂNG NHẬP</h2>
            <p>Hệ thống Quản lý Điểm rèn luyện</p>
        </div>

        @if ($errors->any())
            <div class="error-msg">
                <i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="username">Tên đăng nhập (Email hoặc Mã số)</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="example@itc.edu.vn hoặc Mã số..." required value="{{ old('username') }}">
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                </label>
                <a href="#" class="forgot-link">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn-custom btn-primary btn-submit">
                <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
            </button>
        </form>

        <div class="credential-hint">
            <h4>💡 Tài khoản demo thử nghiệm:</h4>
            <ul>
                <li onclick="fillCred('501240353')">Sinh viên: MSSV <span>501240353</span> (hoặc sinhvien@itc.edu.vn)</li>
                <li onclick="fillCred('bancansu@itc.edu.vn')">Lớp trưởng: <span>bancansu@itc.edu.vn</span></li>
                <li onclick="fillCred('GV001')">Cố vấn: MSNS <span>GV001</span> (hoặc covan@itc.edu.vn)</li>
                <li onclick="fillCred('pctsv@itc.edu.vn')">Phòng CTSV: <span>pctsv@itc.edu.vn</span></li>
                <li onclick="fillCred('btc@itc.edu.vn')">Ban Tổ Chức: <span>btc@itc.edu.vn</span></li>
            </ul>
            <div style="font-size: 0.75rem; margin-top: 0.5rem; color: var(--text-muted);">Mật khẩu chung: <strong style="color: var(--primary); font-weight: 700;">password</strong></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillCred(email) {
        document.getElementById('username').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
