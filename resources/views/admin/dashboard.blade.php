@extends('layouts.portal')

@section('title', 'Quản trị Hệ thống')

@section('styles')
<style>
    .admin-layout {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Tab Switcher */
    .tab-nav {
        display: flex;
        gap: 0.5rem;
        border-bottom: 1px solid var(--border-dark);
        padding-bottom: 0.75rem;
        margin-bottom: 1rem;
    }

    .tab-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        cursor: pointer;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .tab-btn.active {
        color: white;
        background: var(--primary);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);
     }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .grid-form-list {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1.5rem;
    }

    @media (max-width: 1024px) {
        .grid-form-list {
            grid-template-columns: 1fr;
        }
    }



    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        font-weight: 500;
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .data-table th, .data-table td {
        padding: 0.875rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border-dark);
    }

    .data-table th {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
    }

    .data-table tr:hover {
        background: rgba(0, 0, 0, 0.015);
    }

    .badge {
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-admin { background: rgba(239, 68, 68, 0.12); color: #b91c1c; }
    .badge-pctsv { background: rgba(16, 185, 129, 0.12); color: #047857; }
    .badge-teacher { background: rgba(168, 85, 247, 0.12); color: #7e22ce; }
    .badge-bcs { background: rgba(245, 158, 11, 0.12); color: #b45309; }
    .badge-student { background: rgba(6, 182, 212, 0.12); color: #0369a1; }
    .badge-btc { background: rgba(79, 70, 229, 0.12); color: #4338ca; }

    .dynamic-section {
        display: none;
    }

    .dynamic-section.active {
        display: block;
    }
</style>
@endsection

@section('content')
<div class="admin-layout">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-weight: 700; font-size: 1.5rem; color: var(--text-main);">HỆ THỐNG QUẢN TRỊ PORTAL</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Bảng điều khiển quản lý tài khoản, lớp học, môn học và phân công giảng dạy.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="glass-panel" style="padding: 1rem; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.1); color: #a7f3d0; border-radius: 12px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="glass-panel" style="padding: 1rem; border-color: rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.1); color: #fca5a5; border-radius: 12px;">
            <i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}
        </div>
    @endif

    <!-- Main Navigation Tab bar -->
    <div class="glass-panel" style="padding: 2rem;">
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('tab-users')"><i class="fa-solid fa-users"></i> Tài khoản</button>
            <button class="tab-btn" onclick="switchTab('tab-classes')"><i class="fa-solid fa-school"></i> Lớp cố vấn & Cố vấn</button>
            <button class="tab-btn" onclick="switchTab('tab-course-sections')"><i class="fa-solid fa-book-open"></i> Lớp học phần & Giảng dạy</button>
            <button class="tab-btn" onclick="switchTab('tab-allocations')"><i class="fa-solid fa-people-arrows"></i> Phân bổ Sinh viên</button>
            <button class="tab-btn" onclick="switchTab('tab-evaluation-periods')"><i class="fa-solid fa-calendar-days"></i> Kỳ đánh giá</button>
            <button class="tab-btn" onclick="switchTab('tab-criteria')"><i class="fa-solid fa-list-check"></i> Tiêu chí rèn luyện</button>
        </div>

        <!-- TAB 1: USER ACCOUNTS -->
        <div id="tab-users" class="tab-content active">
            <div class="grid-form-list">
                <!-- Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h4 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-user-plus" style="color: var(--primary-light);"></i> Tạo tài khoản</h4>
                    <form action="/admin/users" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="vai_tro">Vai trò</label>
                            <select id="vai_tro" name="vai_tro" class="form-control" onchange="toggleFormFields()" required>
                                <option value="" disabled selected>Chọn vai trò...</option>
                                @foreach($vaiTros as $vt)
                                    <option value="{{ $vt->ma_vai_tro }}">{{ $vt->ten_vai_tro }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="email">Địa chỉ Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="example@itc.edu.vn" required>
                        </div>

                        <div class="form-group">
                            <label for="mat_khau">Mật khẩu ban đầu</label>
                            <input type="password" id="mat_khau" name="mat_khau" class="form-control" placeholder="Tối thiểu 6 ký tự" required value="password">
                        </div>

                        <div class="form-group">
                            <label for="ho_ten">Họ và tên</label>
                            <input type="text" id="ho_ten" name="ho_ten" class="form-control" placeholder="Nhập tên đầy đủ..." required>
                        </div>

                        <!-- Student specific fields -->
                        <div id="student-fields" class="dynamic-section">
                            <div class="form-group">
                                <label for="ma_sinh_vien">Mã số sinh viên (MSSV) <span style="color: var(--danger);">*</span></label>
                                <input type="text" id="ma_sinh_vien" name="ma_sinh_vien" class="form-control" placeholder="Ví dụ: 501240353">
                            </div>
                            <div class="form-group">
                                <label for="lop_id">Lớp cố vấn sinh hoạt <span style="color: var(--danger);">*</span></label>
                                <select id="lop_id" name="lop_id" class="form-control">
                                    <option value="" disabled selected>Chọn lớp sinh hoạt...</option>
                                    @foreach($lops as $lop)
                                        <option value="{{ $lop->id }}">{{ $lop->ma_lop }} - {{ $lop->ten_lop }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Staff specific fields -->
                        <div id="staff-fields" class="dynamic-section">
                            <div class="form-group">
                                <label for="ma_nhan_su">Mã nhân sự (MSNS) <span style="color: var(--danger);">*</span></label>
                                <input type="text" id="ma_nhan_su" name="ma_nhan_su" class="form-control" placeholder="Ví dụ: GV001, CB001">
                            </div>
                            <div class="form-group">
                                <label for="don_vi_id">Đơn vị công tác <span style="color: var(--danger);">*</span></label>
                                <select id="don_vi_id" name="don_vi_id" class="form-control">
                                    <option value="" disabled selected>Chọn đơn vị...</option>
                                    @foreach($donVis as $dv)
                                        <option value="{{ $dv->id }}">{{ $dv->ten_don_vi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Optional Advisor Class for Teachers -->
                        <div id="teacher-fields" class="dynamic-section">
                            <div class="form-group">
                                <label for="lop_co_van_id">Phân công Lớp cố vấn (Không bắt buộc)</label>
                                <select id="lop_co_van_id" name="lop_co_van_id" class="form-control">
                                    <option value="">Không phân công cố vấn</option>
                                    @foreach($lops as $lop)
                                        <option value="{{ $lop->id }}">Cố vấn lớp: {{ $lop->ma_lop }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn-custom btn-primary" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                            <i class="fa-solid fa-save"></i> Tạo tài khoản
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fa-solid fa-users" style="color: var(--secondary);"></i> Danh sách tài khoản</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Họ tên / Email</th>
                                <th>Mã số</th>
                                <th>Vai trò</th>
                                <th>Lớp / Đơn vị</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $u)
                                @php
                                    $student = $u->sinhVien;
                                    $staff = $u->nhanSu;
                                    $code = 'N/A';
                                    $scope = 'N/A';
                                    if ($student) {
                                        $code = $student->ma_sinh_vien;
                                        $scope = $student->lop->ma_lop;
                                    } elseif ($staff) {
                                        $code = $staff->ma_nhan_su;
                                        $scope = $staff->donVi->ten_don_vi ?? 'N/A';
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $student->ho_ten ?? $staff->ho_ten ?? 'Admin' }}</strong>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $u->email }}</div>
                                    </td>
                                    <td><code>{{ $code }}</code></td>
                                    <td>
                                        @foreach($u->vaiTros as $vt)
                                            <span class="badge badge-{{ $vt->ma_vai_tro === 'admin_he_thong' ? 'admin' : ($vt->ma_vai_tro === 'phong_ctsv' ? 'pctsv' : ($vt->ma_vai_tro === 'giang_vien' ? 'teacher' : ($vt->ma_vai_tro === 'ban_can_su_lop' ? 'bcs' : 'student'))) }}">
                                                {{ $vt->ten_vai_tro }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>{{ $scope }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: ADVISED CLASSES & ADVISORS -->
        <div id="tab-classes" class="tab-content">
            <div class="grid-form-list">
                <!-- Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h4 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-square-plus" style="color: var(--success);"></i> Tạo lớp cố vấn</h4>
                    <form action="/admin/classes" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="ma_lop_new">Mã lớp sinh hoạt (Ví dụ: CD24CT5)</label>
                            <input type="text" id="ma_lop_new" name="ma_lop" class="form-control" placeholder="Mã viết liền không dấu..." required>
                        </div>

                        <div class="form-group">
                            <label for="ten_lop_new">Tên lớp đầy đủ</label>
                            <input type="text" id="ten_lop_new" name="ten_lop" class="form-control" placeholder="Tên lớp sinh hoạt đầy đủ..." required>
                        </div>

                        <div class="form-group">
                            <label for="nganh_id_new">Chuyên ngành đào tạo</label>
                            <select id="nganh_id_new" name="nganh_id" class="form-control" required>
                                <option value="" disabled selected>Chọn chuyên ngành...</option>
                                @foreach($nganhs as $nganh)
                                    <option value="{{ $nganh->id }}">{{ $nganh->ten_nganh }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="he_dao_tao_id_new">Hệ đào tạo</label>
                            <select id="he_dao_tao_id_new" name="he_dao_tao_id" class="form-control" required>
                                <option value="" disabled selected>Chọn hệ đào tạo...</option>
                                @foreach($heDaoTaos as $he)
                                    <option value="{{ $he->id }}">{{ $he->ten_he }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="khoa_hoc_new">Khóa học (Ví dụ: Khóa 2024)</label>
                            <input type="text" id="khoa_hoc_new" name="khoa_hoc" class="form-control" placeholder="Ví dụ: Khóa 2024" required>
                        </div>

                        <div class="form-group">
                            <label for="nam_nhap_hoc_new">Năm nhập học (Ví dụ: 2024)</label>
                            <input type="number" id="nam_nhap_hoc_new" name="nam_nhap_hoc" class="form-control" placeholder="2024" required>
                        </div>

                        <div class="form-group">
                            <label for="nhan_su_id_new">Chỉ định giáo viên cố vấn <span style="color: var(--danger);">* Bắt buộc</span></label>
                            <select id="nhan_su_id_new" name="nhan_su_id" class="form-control" required>
                                <option value="" disabled selected>Chọn giáo viên cố vấn lớp...</option>
                                @foreach($giangViens as $gv)
                                    <option value="{{ $gv->id }}">{{ $gv->ho_ten }} (Mã NS: {{ $gv->ma_nhan_su }})</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn-custom btn-success" style="width: 100%; justify-content: center;">
                            <i class="fa-solid fa-save"></i> Tạo lớp & Bổ nhiệm cố vấn
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fa-solid fa-school" style="color: var(--success);"></i> Danh sách lớp cố vấn và Giáo viên</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Mã lớp</th>
                                <th>Tên lớp sinh hoạt</th>
                                <th>Chuyên ngành</th>
                                <th>Hệ đào tạo</th>
                                <th>Giáo viên cố vấn hiện tại</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lops as $lop)
                                @php
                                    $advisorMap = DB::table('phan_cong_co_van')
                                        ->join('nhan_su', 'phan_cong_co_van.nhan_su_id', '=', 'nhan_su.id')
                                        ->where('phan_cong_co_van.lop_id', $lop->id)
                                        ->where('phan_cong_co_van.trang_thai', 'hoat_dong')
                                        ->first();
                                @endphp
                                <tr>
                                    <td><strong>{{ $lop->ma_lop }}</strong></td>
                                    <td>{{ $lop->ten_lop }}</td>
                                    <td>{{ $lop->nganh->ten_nganh }}</td>
                                    <td>{{ $lop->heDaoTao->ten_he }}</td>
                                    <td>
                                        @if($advisorMap)
                                            <span style="color: #c084fc; font-weight: 600;"><i class="fa-solid fa-user-tie"></i> {{ $advisorMap->ho_ten }}</span>
                                        @else
                                            <span style="color: var(--danger); font-weight: 600;"><i class="fa-solid fa-triangle-exclamation"></i> Chưa phân cố vấn</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: COURSE SECTIONS & TEACHERS -->
        <div id="tab-course-sections" class="tab-content">
            <div class="grid-form-list">
                <!-- Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h4 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-book-medical" style="color: var(--primary-light);"></i> Tạo lớp học phần</h4>
                    <form action="/admin/course-sections" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="ma_lhp">Mã lớp học phần (Ví dụ: CD24CT4_LHP_WEB)</label>
                            <input type="text" id="ma_lhp" name="ma_lop_hoc_phan" class="form-control" placeholder="Quy tắc: TênLớp_LHP_MãMôn..." required>
                        </div>

                        <div class="form-group">
                            <label for="mon_hoc_id">Môn học học phần</label>
                            <select id="mon_hoc_id" name="mon_hoc_id" class="form-control" required>
                                <option value="" disabled selected>Chọn môn học...</option>
                                @foreach($monHocs as $mh)
                                    <option value="{{ $mh->id }}">{{ $mh->ma_mon_hoc }} - {{ $mh->ten_mon_hoc }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nhan_su_id_lhp">Phân công Giáo viên giảng dạy <span style="color: var(--danger);">* Bắt buộc</span></label>
                            <select id="nhan_su_id_lhp" name="nhan_su_id" class="form-control" required>
                                <option value="" disabled selected>Chọn giáo viên giảng dạy học phần...</option>
                                @foreach($giangViens as $gv)
                                    <option value="{{ $gv->id }}">{{ $gv->ho_ten }} (Mã NS: {{ $gv->ma_nhan_su }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nam_hoc_id">Năm học</label>
                            <select id="nam_hoc_id" name="nam_hoc_id" class="form-control" required>
                                <option value="" disabled selected>Chọn năm học...</option>
                                @foreach($namHocs as $nh)
                                    <option value="{{ $nh->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $nh->ten_nam_hoc }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="hoc_ky">Học kỳ</label>
                            <select id="hoc_ky" name="hoc_ky" class="form-control" required>
                                <option value="Học kỳ 1" selected>Học kỳ 1</option>
                                <option value="Học kỳ 2">Học kỳ 2</option>
                                <option value="Học kỳ phụ">Học kỳ phụ</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-custom btn-primary" style="width: 100%; justify-content: center;">
                            <i class="fa-solid fa-save"></i> Tạo lớp học phần
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fa-solid fa-book-open" style="color: var(--primary-light);"></i> Danh sách lớp học phần và Giảng dạy</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Mã lớp học phần</th>
                                <th>Tên môn học</th>
                                <th>Giáo viên giảng dạy</th>
                                <th>Học kỳ / Năm học</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $lhps = DB::table('lop_hoc_phan')
                                    ->join('mon_hoc', 'lop_hoc_phan.mon_hoc_id', '=', 'mon_hoc.id')
                                    ->join('nhan_su', 'lop_hoc_phan.nhan_su_id', '=', 'nhan_su.id')
                                    ->join('nam_hoc', 'lop_hoc_phan.nam_hoc_id', '=', 'nam_hoc.id')
                                    ->select('lop_hoc_phan.*', 'mon_hoc.ten_mon_hoc', 'nhan_su.ho_ten', 'nam_hoc.ten_nam_hoc')
                                    ->get();
                            @endphp
                            @foreach($lhps as $lhp)
                                <tr>
                                    <td><strong style="color: var(--primary-light);">{{ $lhp->ma_lop_hoc_phan }}</strong></td>
                                    <td>{{ $lhp->ten_mon_hoc }}</td>
                                    <td><strong style="color: var(--secondary);"><i class="fa-solid fa-user-chalkboard"></i> {{ $lhp->ho_ten }}</strong></td>
                                    <td>{{ $lhp->hoc_ky }} - {{ $lhp->ten_nam_hoc }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: STUDENT ALLOCATIONS -->
        <div id="tab-allocations" class="tab-content">
            <div class="grid-form-list">
                <!-- Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h4 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-user-pen" style="color: var(--warning);"></i> Phân bổ sinh viên</h4>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 1rem;">Admin di chuyển hoặc chỉ định lớp cố vấn sinh hoạt mới cho sinh viên.</p>
                    <form action="/admin/allocate-student" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="sinh_vien_id">Chọn sinh viên chuyển lớp</label>
                            <select id="sinh_vien_id" name="sinh_vien_id" class="form-control" required>
                                <option value="" disabled selected>Chọn sinh viên...</option>
                                @foreach($sinhViens as $sv)
                                    <option value="{{ $sv->id }}">{{ $sv->ho_ten }} (MSSV: {{ $sv->ma_sinh_vien }}) - Hiện lớp: {{ $sv->lop->ma_lop }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="lop_id_allocate">Chọn lớp cố vấn sinh hoạt mới</label>
                            <select id="lop_id_allocate" name="lop_id" class="form-control" required>
                                <option value="" disabled selected>Chọn lớp sinh hoạt đích...</option>
                                @foreach($lops as $lop)
                                    <option value="{{ $lop->id }}">Chuyển vào lớp: {{ $lop->ma_lop }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn-custom btn-warning" style="width: 100%; justify-content: center; color: var(--text-main); font-weight: 700;">
                            <i class="fa-solid fa-people-arrows"></i> Xác nhận chuyển lớp cố vấn
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fa-solid fa-users-viewfinder" style="color: var(--warning);"></i> Danh sách sinh viên và lớp cố vấn hiện tại</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Mã số sinh viên</th>
                                <th>Họ và tên</th>
                                <th>Email liên kết</th>
                                <th>Lớp cố vấn hiện tại</th>
                                <th>Hệ đào tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $svs = \App\Models\SinhVien::with(['lop.heDaoTao', 'nguoiDung'])->get();
                            @endphp
                            @foreach($svs as $sv)
                                <tr>
                                    <td><code>{{ $sv->ma_sinh_vien }}</code></td>
                                    <td><strong>{{ $sv->ho_ten }}</strong></td>
                                    <td>{{ $sv->nguoiDung->email ?? 'N/A' }}</td>
                                    <td><span class="badge badge-student">{{ $sv->lop->ma_lop }}</span></td>
                                    <td>{{ $sv->lop->heDaoTao->ten_he }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 5: EVALUATION PERIODS -->
        <div id="tab-evaluation-periods" class="tab-content">
            <div class="grid-form-list">
                <!-- Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h4 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-calendar-plus" style="color: var(--primary-light);"></i> Tạo kỳ đánh giá</h4>
                    <form action="/admin/evaluation-periods" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nam_hoc_id_period">Năm học</label>
                            <select id="nam_hoc_id_period" name="nam_hoc_id" class="form-control" required>
                                <option value="" disabled selected>Chọn năm học...</option>
                                @foreach($namHocs as $nh)
                                    <option value="{{ $nh->id }}">{{ $nh->ten_nam_hoc }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bo_tieu_chi_id_period">Bộ tiêu chí áp dụng</label>
                            <select id="bo_tieu_chi_id_period" name="bo_tieu_chi_id" class="form-control" required>
                                <option value="" disabled selected>Chọn bộ tiêu chí...</option>
                                @foreach($boTieuChis as $btc)
                                    <option value="{{ $btc->id }}">{{ $btc->ten_bo_tieu_chi }} (v{{ $btc->phien_ban }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="hoc_ky_period">Học kỳ</label>
                            <select id="hoc_ky_period" name="hoc_ky" class="form-control" required>
                                <option value="Học kỳ 1">Học kỳ 1</option>
                                <option value="Học kỳ 2">Học kỳ 2</option>
                                <option value="Học kỳ phụ">Học kỳ phụ</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="ten_ky_danh_gia">Tên kỳ đánh giá</label>
                            <input type="text" id="ten_ky_danh_gia" name="ten_ky_danh_gia" class="form-control" placeholder="Ví dụ: Kỳ đánh giá học kỳ 1 năm học 2025-2026" required>
                        </div>

                        <div class="form-group">
                            <label for="ngay_bat_dau">Ngày bắt đầu kỳ</label>
                            <input type="date" id="ngay_bat_dau" name="ngay_bat_dau" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="ngay_ket_thuc">Ngày kết thúc kỳ</label>
                            <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="han_sinh_vien_tu_danh_gia">Hạn sinh viên tự đánh giá</label>
                            <input type="datetime-local" id="han_sinh_vien_tu_danh_gia" name="han_sinh_vien_tu_danh_gia" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="han_lop_duyet">Hạn lớp duyệt (Ban cán sự)</label>
                            <input type="datetime-local" id="han_lop_duyet" name="han_lop_duyet" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="han_co_van_duyet">Hạn cố vấn duyệt (Giảng viên)</label>
                            <input type="datetime-local" id="han_co_van_duyet" name="han_co_van_duyet" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="han_pctsv_duyet">Hạn Phòng CTSV duyệt</label>
                            <input type="datetime-local" id="han_pctsv_duyet" name="han_pctsv_duyet" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="trang_thai_period">Trạng thái ban đầu</label>
                            <select id="trang_thai_period" name="trang_thai" class="form-control" required>
                                <option value="chua_mo" selected>Chưa mở</option>
                                <option value="dang_mo">Đang mở (Kích hoạt và đóng các kỳ khác)</option>
                                <option value="da_dong">Đã đóng</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-custom btn-primary" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                            <i class="fa-solid fa-save"></i> Lưu kỳ đánh giá
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fa-solid fa-calendar-check" style="color: var(--primary-light);"></i> Danh sách kỳ đánh giá</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tên kỳ / Học kỳ</th>
                                <th>Thời gian hoạt động</th>
                                <th>Hạn chót các bước</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kyDanhGias as $ky)
                                <tr>
                                    <td>
                                        <strong>{{ $ky->ten_ky_danh_gia }}</strong>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">
                                            Năm học: {{ $ky->namHoc->ten_nam_hoc ?? 'N/A' }} | Bộ tiêu chí: {{ $ky->boTieuChi->ten_bo_tieu_chi ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size: 0.85rem;">
                                            Từ: {{ \Carbon\Carbon::parse($ky->ngay_bat_dau)->format('d/m/Y') }}<br>
                                            Đến: {{ \Carbon\Carbon::parse($ky->ngay_ket_thuc)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td style="font-size: 0.8rem;">
                                        SV: {{ $ky->han_sinh_vien_tu_danh_gia ? \Carbon\Carbon::parse($ky->han_sinh_vien_tu_danh_gia)->format('d/m/Y H:i') : 'Không' }}<br>
                                        Lớp: {{ $ky->han_lop_duyet ? \Carbon\Carbon::parse($ky->han_lop_duyet)->format('d/m/Y H:i') : 'Không' }}<br>
                                        Cố vấn: {{ $ky->han_co_van_duyet ? \Carbon\Carbon::parse($ky->han_co_van_duyet)->format('d/m/Y H:i') : 'Không' }}<br>
                                        CTSV: {{ $ky->han_pctsv_duyet ? \Carbon\Carbon::parse($ky->han_pctsv_duyet)->format('d/m/Y H:i') : 'Không' }}
                                    </td>
                                    <td>
                                        @if($ky->trang_thai === 'dang_mo')
                                            <span class="badge badge-pctsv"><i class="fa-solid fa-lock-open"></i> Đang mở</span>
                                        @elseif($ky->trang_thai === 'da_dong')
                                            <span class="badge badge-admin"><i class="fa-solid fa-lock"></i> Đã đóng</span>
                                        @else
                                            <span class="badge badge-bcs"><i class="fa-solid fa-clock"></i> Chưa mở</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="/admin/evaluation-periods/{{ $ky->id }}/toggle" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-custom {{ $ky->trang_thai === 'dang_mo' ? 'btn-danger' : 'btn-success' }}" style="padding: 0.35rem 0.7rem; font-size: 0.8rem;">
                                                @if($ky->trang_thai === 'dang_mo')
                                                    <i class="fa-solid fa-toggle-on"></i> Đóng kỳ
                                                @else
                                                    <i class="fa-solid fa-toggle-off"></i> Kích hoạt
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 6: TRAINING CRITERIA -->
        <div id="tab-criteria" class="tab-content">
            <div class="grid-form-list">
                <!-- Form -->
                <div class="glass-panel" style="padding: 1.5rem;">
                    <h4 style="font-weight: 700; margin-bottom: 1.25rem;"><i class="fa-solid fa-folder-plus" style="color: var(--secondary);"></i> Thêm tiêu chí mới</h4>
                    <form action="/admin/criteria" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="bo_tieu_chi_id_crit">Thuộc bộ tiêu chí</label>
                            <select id="bo_tieu_chi_id_crit" name="bo_tieu_chi_id" class="form-control" required>
                                <option value="" disabled selected>Chọn bộ tiêu chí...</option>
                                @foreach($boTieuChis as $btc)
                                    <option value="{{ $btc->id }}">{{ $btc->ten_bo_tieu_chi }} (v{{ $btc->phien_ban }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tieu_chi_cha_id">Tiêu chí cha (Nếu là tiêu chí con)</label>
                            <select id="tieu_chi_cha_id" name="tieu_chi_cha_id" class="form-control">
                                <option value="">Không có (Là tiêu chí gốc cấp 1)</option>
                                @foreach($tieuChis as $parentTc)
                                    <option value="{{ $parentTc->id }}">
                                        [{{ $parentTc->boTieuChi->ten_bo_tieu_chi ?? 'N/A' }}] {{ $parentTc->ma_tieu_chi }} - {{ \Illuminate\Support\Str::limit($parentTc->ten_tieu_chi, 50) }} (Cấp {{ $parentTc->cap_do }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="ma_tieu_chi">Mã tiêu chí (Ví dụ: I.1, I.1.a, II.2)</label>
                            <input type="text" id="ma_tieu_chi" name="ma_tieu_chi" class="form-control" placeholder="Mã định danh tiêu chí..." required>
                        </div>

                        <div class="form-group">
                            <label for="ten_tieu_chi_crit">Nội dung tiêu chí</label>
                            <textarea id="ten_tieu_chi_crit" name="ten_tieu_chi" class="form-control" placeholder="Mô tả nội dung chi tiết của tiêu chí..." rows="3" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="diem_toi_da">Điểm tối đa đạt được</label>
                            <input type="number" step="0.1" id="diem_toi_da" name="diem_toi_da" class="form-control" placeholder="Ví dụ: 10.0" required>
                        </div>

                        <div class="form-group">
                            <label for="cho_phep_sinh_vien_tu_khai">Cho phép sinh viên tự khai</label>
                            <select id="cho_phep_sinh_vien_tu_khai" name="cho_phep_sinh_vien_tu_khai" class="form-control">
                                <option value="1" selected>Có cho phép</option>
                                <option value="0">Không cho phép (Chỉ lấy điểm tự động hoặc cấp trên duyệt)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bat_buoc_minh_chung">Bắt buộc tải lên minh chứng</label>
                            <select id="bat_buoc_minh_chung" name="bat_buoc_minh_chung" class="form-control">
                                <option value="0" selected>Không bắt buộc</option>
                                <option value="1">Bắt buộc minh chứng đính kèm</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-custom btn-secondary" style="width: 100%; justify-content: center; margin-top: 0.5rem; color: var(--text-main);">
                            <i class="fa-solid fa-save"></i> Thêm tiêu chí
                        </button>
                    </form>
                </div>

                <!-- Tree View Table -->
                <div class="table-responsive">
                    <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fa-solid fa-sitemap" style="color: var(--secondary);"></i> Danh sách tiêu chí rèn luyện</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Nội dung tiêu chí / Chỉnh sửa</th>
                                <th>Điểm tối đa</th>
                                <th>Thuộc bộ tiêu chí</th>
                                <th>Tự khai / Minh chứng</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tieuChis as $tc)
                                <tr>
                                    <td><code>{{ $tc->ma_tieu_chi }}</code></td>
                                    <td>
                                        <div style="padding-left: {{ ($tc->cap_do - 1) * 1.5 }}rem;">
                                            <span id="label-name-{{ $tc->id }}" style="{{ $tc->cap_do == 1 ? 'font-weight: 700; color: var(--text-main);' : '' }}">
                                                {{ $tc->ten_tieu_chi }}
                                            </span>
                                            <span id="label-score-{{ $tc->id }}" class="text-muted" style="font-size: 0.85rem; margin-left: 0.5rem;">
                                                (Max: {{ $tc->diem_toi_da }}đ)
                                            </span>
                                            
                                            <!-- Dynamic Inline Edit Form -->
                                            <form id="edit-form-{{ $tc->id }}" action="/admin/criteria/{{ $tc->id }}/update" method="POST" style="display:none; margin-top:0.5rem;">
                                                @csrf
                                                <div style="display:flex; gap:0.5rem; align-items: center;">
                                                    <input type="text" name="ten_tieu_chi" value="{{ $tc->ten_tieu_chi }}" class="form-control" style="flex:3; padding: 0.4rem; font-size: 0.9rem;" required>
                                                    <input type="number" step="0.1" name="diem_toi_da" value="{{ $tc->diem_toi_da }}" class="form-control" style="flex:1; padding: 0.4rem; font-size: 0.9rem;" required>
                                                    <button type="submit" class="btn-custom btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;"><i class="fa-solid fa-save"></i></button>
                                                    <button type="button" onclick="toggleEdit({{ $tc->id }})" class="btn-custom" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; background:rgba(255,255,255,0.1);"><i class="fa-solid fa-times"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                    <td><strong>{{ $tc->diem_toi_da }}đ</strong></td>
                                    <td style="font-size: 0.8rem; color: var(--text-muted);">{{ $tc->boTieuChi->ten_bo_tieu_chi ?? 'N/A' }}</td>
                                    <td>
                                        <span style="font-size: 0.8rem;">
                                            Tự khai: {{ $tc->cho_phep_sinh_vien_tu_khai ? 'Có' : 'Không' }}<br>
                                            Minh chứng: {{ $tc->bat_buoc_minh_chung ? 'Bắt buộc' : 'Không' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" onclick="toggleEdit({{ $tc->id }})" class="btn-custom btn-secondary" style="padding: 0.35rem 0.7rem; font-size: 0.8rem; color: var(--text-main);">
                                            <i class="fa-solid fa-pen-to-square"></i> Sửa nhanh
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        let targetBtn = Array.from(document.querySelectorAll('.tab-btn')).find(btn => btn.getAttribute('onclick').includes(tabId));
        if (targetBtn) targetBtn.classList.add('active');
        
        document.getElementById(tabId).classList.add('active');
    }

    function toggleEdit(id) {
        let lblName = document.getElementById('label-name-' + id);
        let lblScore = document.getElementById('label-score-' + id);
        let form = document.getElementById('edit-form-' + id);
        if (form.style.display === 'none') {
            form.style.display = 'block';
            lblName.style.display = 'none';
            lblScore.style.display = 'none';
        } else {
            form.style.display = 'none';
            lblName.style.display = 'inline';
            lblScore.style.display = 'inline';
        }
    }

    function toggleFormFields() {
        let role = document.getElementById('vai_tro').value;
        let studentFields = document.getElementById('student-fields');
        let staffFields = document.getElementById('staff-fields');
        let teacherFields = document.getElementById('teacher-fields');

        studentFields.classList.remove('active');
        staffFields.classList.remove('active');
        teacherFields.classList.remove('active');

        document.getElementById('ma_sinh_vien').required = false;
        document.getElementById('lop_id').required = false;
        document.getElementById('ma_nhan_su').required = false;
        document.getElementById('don_vi_id').required = false;

        if (role === 'sinh_vien' || role === 'ban_can_su_lop') {
            studentFields.classList.add('active');
            document.getElementById('ma_sinh_vien').required = true;
            document.getElementById('lop_id').required = true;
        } else if (role === 'giang_vien') {
            staffFields.classList.add('active');
            teacherFields.classList.add('active');
            document.getElementById('ma_nhan_su').required = true;
            document.getElementById('don_vi_id').required = true;
        } else if (role === 'phong_ctsv' || role === 'don_vi_to_chuc') {
            staffFields.classList.add('active');
            document.getElementById('ma_nhan_su').required = true;
            document.getElementById('don_vi_id').required = true;
        }
    }
</script>
@endsection
