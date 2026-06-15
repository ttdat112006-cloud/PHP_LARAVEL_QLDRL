@extends('qlrl.layout')

@section('title', 'Sinh viên')

@section('content')
    <h1>Không gian sinh viên</h1>
    <p class="muted">{{ $student->ho_ten }} · {{ $student->ma_sv ?? $student->ma_sinh_vien ?? '' }}</p>

    <div class="grid section">
        <div class="card">
            <strong>Đợt đánh giá</strong>
            <h2>{{ $dot->ten_dot ?? 'Chưa có đợt' }}</h2>
            <p class="muted">{{ $dot->hoc_ky ?? '' }} {{ $dot->nam_hoc ?? '' }}</p>
        </div>
        <div class="card">
            <strong>Trạng thái phiếu</strong>
            <h2>{{ $phieu->trang_thai ?? 'Chưa tạo' }}</h2>
        </div>
        <div class="card">
            <strong>Điểm cuối</strong>
            <h2>{{ $phieu->tong_diem_cuoi ?? $phieu->tong_diem_sv ?? 0 }}</h2>
            <p class="muted">{{ $phieu->xep_loai ?? 'Chưa xếp loại' }}</p>
        </div>
    </div>

    @if($dot && $phieu)
        <form class="card section" action="{{ route('qlrl.student.scores') }}" method="POST">
            @csrf
            <input type="hidden" name="dot_id" value="{{ $dot->id }}">
            <h2>Phiếu tự đánh giá</h2>
            <table>
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tiêu chí</th>
                        <th>Nhóm</th>
                        <th>Điểm tối đa</th>
                        <th>Tự chấm</th>
                        <th>CV</th>
                        <th>Cuối</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $criterion)
                        <tr>
                            <td>{{ $criterion->ma_tc ?? $criterion->ma_tieu_chi }}</td>
                            <td>{{ $criterion->ten_tc ?? $criterion->ten_tieu_chi }}</td>
                            <td>{{ $criterion->ten_btc }}</td>
                            <td>{{ $criterion->diem_max }}</td>
                            <td><input type="number" step="0.25" min="0" max="{{ $criterion->diem_max }}" name="scores[{{ $criterion->id }}]" value="{{ $criterion->diem_sv ?? 0 }}"></td>
                            <td>{{ $criterion->diem_cv ?? '-' }}</td>
                            <td>{{ $criterion->diem_cuoi ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="section">
                <label>Ghi chú sinh viên</label>
                <textarea name="ghi_chu_sv" rows="3">{{ $phieu->ghi_chu_sv }}</textarea>
            </div>
            <div class="actions section">
                <button class="btn" type="submit">Nộp phiếu</button>
            </div>
        </form>

        <div class="two section">
            <form class="card" action="{{ route('qlrl.student.evidence') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h2>Nộp minh chứng</h2>
                <input type="hidden" name="phieu_id" value="{{ $phieu->id }}">
                <label>Tiêu chí</label>
                <select name="tc_id" required>
                    @foreach($criteria as $criterion)
                        <option value="{{ $criterion->id }}">{{ $criterion->ma_tc ?? $criterion->ma_tieu_chi }} - {{ $criterion->ten_tc ?? $criterion->ten_tieu_chi }}</option>
                    @endforeach
                </select>
                <label class="section">File</label>
                <input type="file" name="file" required>
                <label class="section">Mô tả</label>
                <textarea name="mo_ta" rows="3"></textarea>
                <button class="btn section" type="submit">Gửi minh chứng</button>
            </form>

            <form class="card" action="{{ route('qlrl.student.complaints') }}" method="POST">
                @csrf
                <h2>Gửi khiếu nại</h2>
                <input type="hidden" name="phieu_id" value="{{ $phieu->id }}">
                <label>Tiêu chí</label>
                <select name="tc_id">
                    <option value="">Khiếu nại tổng thể</option>
                    @foreach($criteria as $criterion)
                        <option value="{{ $criterion->id }}">{{ $criterion->ma_tc ?? $criterion->ma_tieu_chi }} - {{ $criterion->ten_tc ?? $criterion->ten_tieu_chi }}</option>
                    @endforeach
                </select>
                <label class="section">Điểm đề nghị</label>
                <input type="number" step="0.25" name="diem_de_nghi">
                <label class="section">Nội dung</label>
                <textarea name="noi_dung" rows="4" required></textarea>
                <button class="btn section" type="submit">Gửi khiếu nại</button>
            </form>
        </div>

        <div class="two section">
            <div class="card">
                <h2>Minh chứng đã gửi</h2>
                <table>
                    <thead><tr><th>File</th><th>Trạng thái</th><th>Ghi chú</th></tr></thead>
                    <tbody>
                        @forelse($evidences as $evidence)
                            <tr><td>{{ $evidence->ten_file }}</td><td>{{ $evidence->trang_thai }}</td><td>{{ $evidence->ghi_chu_duyet }}</td></tr>
                        @empty
                            <tr><td colspan="3">Chưa có minh chứng.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card">
                <h2>Khiếu nại</h2>
                <table>
                    <thead><tr><th>Nội dung</th><th>Trạng thái</th><th>Kết quả</th></tr></thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                            <tr><td>{{ $complaint->noi_dung }}</td><td>{{ $complaint->trang_thai }}</td><td>{{ $complaint->ket_qua_xu_ly }}</td></tr>
                        @empty
                            <tr><td colspan="3">Chưa có khiếu nại.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
