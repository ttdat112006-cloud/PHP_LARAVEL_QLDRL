{{-- Sidebar navigation - auto shows/hides sections based on role --}}
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/" class="brand-link d-flex align-items-center gap-2 px-3 py-3">
        <div class="brand-image d-flex align-items-center justify-content-center bg-white rounded-circle" style="width:34px;height:34px;flex-shrink:0">
            <span style="font-size:1rem">🎓</span>
        </div>
        <span class="brand-text fw-bold text-white ms-1">QLĐRL</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <img src="{{ auth()->user()->avatar_url }}" class="img-circle elevation-2" alt="User Image" width="34" height="34">
            </div>
            <div class="info ms-2">
                <a href="#" class="d-block text-white fw-semibold" style="font-size:0.85rem">{{ auth()->user()->ho_ten }}</a>
                <small class="text-white-50">{{ auth()->user()->role?->ten_role }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                {{-- ── ADMIN ── --}}
                @if(auth()->user()->hasRole('ADMIN'))
                <li class="nav-header" style="color:rgba(255,255,255,0.4);font-size:0.7rem;letter-spacing:0.1em">QUẢN TRỊ HỆ THỐNG</li>

                <li class="nav-item">
                    <a href="/admin" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->is('admin/users*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Tài khoản <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="/admin/users" class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Danh sách</p></a></li>
                        <li class="nav-item"><a href="/admin/users/create" class="nav-link {{ request()->is('admin/users/create') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Thêm tài khoản</p></a></li>
                    </ul>
                </li>

                <li class="nav-item {{ request()->is('admin/khoa*','admin/lop*','admin/nam-hoc*','admin/import-sinh-vien*','admin/co-van*','admin/phan-cong*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-university"></i>
                        <p>Cơ cấu đào tạo <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="/admin/khoa" class="nav-link {{ request()->is('admin/khoa') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Khoa</p></a></li>
                        <li class="nav-item"><a href="/admin/lop" class="nav-link {{ request()->is('admin/lop') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Lớp</p></a></li>
                        <li class="nav-item"><a href="/admin/nam-hoc" class="nav-link {{ request()->is('admin/nam-hoc') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Năm học / Học kỳ</p></a></li>
                        <li class="nav-item"><a href="/admin/import-sinh-vien" class="nav-link {{ request()->is('admin/import-sinh-vien') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Import sinh viên</p></a></li>
                        <li class="nav-item"><a href="/admin/co-van" class="nav-link {{ request()->is('admin/co-van') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Cố vấn học tập</p></a></li>
                        <li class="nav-item"><a href="/admin/phan-cong" class="nav-link {{ request()->is('admin/phan-cong') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Phân công cố vấn</p></a></li>
                    </ul>
                </li>

                <li class="nav-item {{ request()->is('admin/clb*','admin/su-kien*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-star"></i>
                        <p>CLB & Sự kiện <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="/admin/clb" class="nav-link {{ request()->is('admin/clb') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Câu lạc bộ</p></a></li>
                        <li class="nav-item"><a href="/admin/su-kien" class="nav-link {{ request()->is('admin/su-kien*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Sự kiện phân bổ</p></a></li>
                    </ul>
                </li>

                <li class="nav-item {{ request()->is('admin/bo-tieu-chi*','admin/tieu-chi*','admin/quy-tac*','admin/xep-loai*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-list-check"></i>
                        <p>Tiêu chí ĐRL <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="/admin/bo-tieu-chi" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Bộ tiêu chí</p></a></li>
                        <li class="nav-item"><a href="/admin/tieu-chi" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Tiêu chí chi tiết</p></a></li>
                        <li class="nav-item"><a href="/admin/quy-tac" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Quy tắc tính điểm</p></a></li>
                        <li class="nav-item"><a href="/admin/xep-loai" class="nav-link {{ request()->is('admin/xep-loai*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i><p>Cấu hình xếp loại</p></a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="/admin/dot-danh-gia" class="nav-link {{ request()->is('admin/dot-danh-gia*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Đợt đánh giá</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/admin/bo-phan" class="nav-link {{ request()->is('admin/bo-phan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Bộ phận</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/admin/thong-bao" class="nav-link {{ request()->is('admin/thong-bao*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Thông báo</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/admin/nhat-ky" class="nav-link {{ request()->is('admin/nhat-ky*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Nhật ký hệ thống</p>
                    </a>
                </li>
                @endif

                {{-- ── CTSV ── --}}
                @if(auth()->user()->hasRole('CTSV') || auth()->user()->hasRole('ADMIN'))
                @if(!auth()->user()->hasRole('ADMIN'))
                <li class="nav-header" style="color:rgba(255,255,255,0.4);font-size:0.7rem;letter-spacing:0.1em">CÔNG TÁC SINH VIÊN</li>
                <li class="nav-item">
                    <a href="/ctsv" class="nav-link {{ request()->is('ctsv') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                @else
                <li class="nav-header" style="color:rgba(255,255,255,0.4);font-size:0.7rem;letter-spacing:0.1em">MODULE CTSV</li>
                @endif
                <li class="nav-item">
                    <a href="/admin/su-kien" class="nav-link {{ request()->is('admin/su-kien*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-plus"></i><p>Duyệt & quản lý sự kiện</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ctsv/dot" class="nav-link {{ request()->is('ctsv/dot*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-check"></i><p>Đợt đánh giá</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ctsv/phieu" class="nav-link {{ request()->is('ctsv/phieu*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i><p>Phiếu đánh giá</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ctsv/minh-chung" class="nav-link {{ request()->is('ctsv/minh-chung*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-paperclip"></i><p>Minh chứng</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ctsv/khieu-nai" class="nav-link {{ request()->is('ctsv/khieu-nai*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-gavel"></i><p>Khiếu nại</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ctsv/khieu-nai-thoi-gian" class="nav-link {{ request()->is('ctsv/khieu-nai-thoi-gian*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-clock"></i><p>Thời gian khiếu nại</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ctsv/bao-cao" class="nav-link {{ request()->is('ctsv/bao-cao*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-bar"></i><p>Báo cáo thống kê</p>
                    </a>
                </li>
                @endif

                {{-- ── CỐ VẤN ── --}}
                @if(auth()->user()->hasRole('CV'))
                <li class="nav-header" style="color:rgba(255,255,255,0.4);font-size:0.7rem;letter-spacing:0.1em">CỐ VẤN HỌC TẬP</li>
                <li class="nav-item">
                    <a href="/advisor" class="nav-link {{ request()->is('advisor') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/advisor/phieu" class="nav-link {{ request()->is('advisor/phieu*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-clipboard-check"></i><p>Duyệt phiếu ĐRL</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/advisor/khieu-nai" class="nav-link {{ request()->is('advisor/khieu-nai*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-gavel"></i><p>Khiếu nại</p>
                    </a>
                </li>
                @endif

                {{-- ── SINH VIÊN ── --}}
                @if(auth()->user()->hasRole('SV'))
                <li class="nav-header" style="color:rgba(255,255,255,0.4);font-size:0.7rem;letter-spacing:0.1em">SINH VIÊN</li>
                <li class="nav-item">
                    <a href="/student" class="nav-link {{ request()->is('student') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i><p>Phiếu rèn luyện</p>
                    </a>
                </li>
                @if(auth()->user()->sinhVien?->thanhVienClbs()->where('trang_thai', true)->whereIn('vai_tro', ['Chủ nhiệm', 'Phó chủ nhiệm', 'Ban chấp hành'])->exists())
                <li class="nav-item">
                    <a href="/admin/su-kien" class="nav-link {{ request()->is('admin/su-kien*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-plus"></i><p>Sự kiện CLB</p>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a href="/student#minh-chung" class="nav-link">
                        <i class="nav-icon fas fa-paperclip"></i><p>Minh chứng</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/student#khieu-nai" class="nav-link">
                        <i class="nav-icon fas fa-comment-dots"></i><p>Khiếu nại</p>
                    </a>
                </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>
