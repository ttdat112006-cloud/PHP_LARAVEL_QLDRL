<?php

namespace App\Http\Controllers;

use App\Models\BaoCaoXuatFile;
use App\Models\DotDanhGia;
use App\Models\HocKy;
use App\Models\ImportSinhVien;
use App\Models\ImportSinhVienChiTiet;
use App\Models\KhoaHoc;
use App\Models\Lop;
use App\Models\NamHoc;
use App\Models\Role;
use App\Models\SinhVien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CobanFeatureController extends Controller
{
    public function namHocIndex()
    {
        $namHocs = NamHoc::with('hocKys')->latest()->paginate(15);

        return view('admin.nam_hoc.index', compact('namHocs'));
    }

    public function storeNamHoc(Request $request)
    {
        $data = $request->validate([
            'ma_nam_hoc' => 'required|string|max:20|unique:nam_hoc,ma_nam_hoc',
            'ten_nam_hoc' => 'required|string|max:100',
            'nam_bat_dau' => 'required|integer|min:2000|max:2100',
            'nam_ket_thuc' => 'required|integer|gt:nam_bat_dau|max:2101',
        ]);

        NamHoc::create($data + ['trang_thai' => true]);

        return back()->with('success', 'Da tao nam hoc.');
    }

    public function storeHocKy(Request $request)
    {
        $data = $request->validate([
            'nam_hoc_id' => 'required|exists:nam_hoc,id',
            'ma_hoc_ky' => 'required|string|max:30|unique:hoc_ky,ma_hoc_ky',
            'ten_hoc_ky' => 'required|string|max:100',
            'thu_tu' => 'required|integer|min:1|max:3',
            'ngay_bat_dau' => 'nullable|date',
            'ngay_ket_thuc' => 'nullable|date|after_or_equal:ngay_bat_dau',
        ]);

        HocKy::create($data + ['trang_thai' => true]);

        return back()->with('success', 'Da tao hoc ky.');
    }

    public function importSinhVienIndex()
    {
        $imports = ImportSinhVien::with('importBoi')->latest()->paginate(15);

        return view('admin.import_sinh_vien.index', compact('imports'));
    }

    public function importSinhVien(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');
        $path = $file->store('imports/sinh_vien');

        $import = ImportSinhVien::create([
            'ten_file' => $file->getClientOriginalName(),
            'duong_dan_file' => $path,
            'trang_thai' => 'Dang xu ly',
            'import_boi' => Auth::id(),
        ]);

        [$total, $success, $errors] = $this->processStudentCsv($import, $path);

        $import->update([
            'tong_dong' => $total,
            'so_dong_thanh_cong' => $success,
            'so_dong_loi' => $errors,
            'trang_thai' => $errors > 0 ? 'Co loi' : 'Thanh cong',
        ]);

        return back()->with('success', "Da import {$success}/{$total} dong sinh vien.");
    }

    public function exportBaoCao(Request $request)
    {
        $data = $request->validate([
            'dot_id' => 'required|exists:dot_danh_gia,id',
            'loai' => 'nullable|in:tam_tinh,chinh_thuc',
        ]);

        $dot = DotDanhGia::findOrFail($data['dot_id']);
        $isOfficial = ($data['loai'] ?? 'tam_tinh') === 'chinh_thuc';

        if ($isOfficial) {
            $totalSheets = DB::table('phieu_danh_gia')->where('dot_id', $dot->id)->count();
            $lockedSheets = DB::table('phieu_danh_gia')->where('dot_id', $dot->id)->where('da_khoa', true)->count();

            if ($totalSheets === 0 || $lockedSheets !== $totalSheets) {
                return back()->withErrors(['bao_cao' => 'Chỉ được xuất báo cáo chính thức khi toàn bộ phiếu trong đợt đã được CTSV khóa.']);
            }
        }

        $rows = DB::table('phieu_danh_gia')
            ->join('sinh_vien', 'phieu_danh_gia.sv_id', '=', 'sinh_vien.id')
            ->join('lop', 'sinh_vien.lop_id', '=', 'lop.id')
            ->join('khoa', 'sinh_vien.khoa_id', '=', 'khoa.id')
            ->where('phieu_danh_gia.dot_id', $dot->id)
            ->when($isOfficial, fn ($query) => $query->where('phieu_danh_gia.da_khoa', true))
            ->select(
                'sinh_vien.ma_sv',
                'sinh_vien.ho_ten',
                'lop.ten_lop',
                'khoa.ten_khoa',
                'phieu_danh_gia.tong_diem_sv',
                'phieu_danh_gia.tong_diem_cv',
                'phieu_danh_gia.tong_diem_cuoi',
                'phieu_danh_gia.xep_loai',
                'phieu_danh_gia.trang_thai'
            )
            ->orderBy('khoa.ten_khoa')
            ->orderBy('lop.ten_lop')
            ->orderBy('sinh_vien.ma_sv')
            ->get();

        $reportType = $isOfficial ? 'chinh-thuc' : 'tam-tinh';
        $filename = "bao-cao-drl-{$reportType}-{$dot->id}-".now()->format('YmdHis').'.csv';

        BaoCaoXuatFile::create([
            'loai_bao_cao' => $isOfficial ? 'Danh sách điểm chính thức theo đợt' : 'Danh sách điểm tạm tính theo đợt',
            'dinh_dang' => 'CSV',
            'dot_id' => $dot->id,
            'ten_file' => $filename,
            'xuat_boi' => Auth::id(),
        ]);

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Ma SV', 'Ho ten', 'Lop', 'Khoa', 'Diem SV', 'Diem CV', 'Diem cuoi', 'Xep loai', 'Trang thai']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->ma_sv,
                    $row->ho_ten,
                    $row->ten_lop,
                    $row->ten_khoa,
                    $row->tong_diem_sv,
                    $row->tong_diem_cv,
                    $row->tong_diem_cuoi,
                    $row->xep_loai,
                    $row->trang_thai,
                ]);
            }

            fclose($out);
        };

        return Response::streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function processStudentCsv(ImportSinhVien $import, string $path): array
    {
        $fullPath = Storage::path($path);
        $handle = fopen($fullPath, 'r');

        if (! $handle) {
            $import->update(['trang_thai' => 'That bai']);

            return [0, 0, 0];
        }

        $header = null;
        $total = 0;
        $success = 0;
        $errors = 0;

        while (($row = fgetcsv($handle, 0, $this->detectDelimiter($fullPath))) !== false) {
            if ($header === null) {
                $header = array_map(fn ($value) => Str::slug(trim((string) $value), '_'), $row);

                continue;
            }

            if ($row === [null] || count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $total++;
            $payload = array_combine($header, array_slice(array_pad($row, count($header), null), 0, count($header)));
            $result = $this->importStudentRow($payload ?: []);

            ImportSinhVienChiTiet::create([
                'import_id' => $import->id,
                'ma_sv' => $payload['ma_sv'] ?? null,
                'ho_ten' => $payload['ho_ten'] ?? null,
                'email' => $payload['email'] ?? null,
                'so_dien_thoai' => $payload['so_dien_thoai'] ?? null,
                'gioi_tinh' => $payload['gioi_tinh'] ?? null,
                'ngay_sinh' => $payload['ngay_sinh'] ?? null,
                'ma_lop' => $payload['ma_lop'] ?? null,
                'ma_khoa' => $payload['ma_khoa'] ?? null,
                'trang_thai' => $result['ok'] ? 'Da import' : 'Loi',
                'loi' => $result['error'] ?? null,
                'user_id' => $result['user_id'] ?? null,
                'sinh_vien_id' => $result['sinh_vien_id'] ?? null,
            ]);

            $result['ok'] ? $success++ : $errors++;
        }

        fclose($handle);

        return [$total, $success, $errors];
    }

    private function importStudentRow(array $row): array
    {
        $required = ['ma_sv', 'ho_ten', 'email', 'ma_lop'];
        foreach ($required as $field) {
            if (blank($row[$field] ?? null)) {
                return ['ok' => false, 'error' => "Thieu cot {$field}"];
            }
        }

        if (User::where('email', $row['email'])->exists() || SinhVien::where('ma_sv', $row['ma_sv'])->exists()) {
            return ['ok' => false, 'error' => 'Trung email hoac ma sinh vien'];
        }

        $lop = Lop::where('ma_lop', $row['ma_lop'])->first();
        if (! $lop) {
            return ['ok' => false, 'error' => 'Khong tim thay lop'];
        }

        $role = Role::where('ma_role', 'SV')->first();
        if (! $role) {
            return ['ok' => false, 'error' => 'Chua co role SV'];
        }

        $khoaHocId = $lop->khoa_hoc_id ?: KhoaHoc::query()->value('id');

        return DB::transaction(function () use ($row, $lop, $role, $khoaHocId) {
            $user = User::create([
                'username' => $row['ma_sv'],
                'email' => $row['email'],
                'password' => Hash::make($row['ma_sv']),
                'ho_ten' => $row['ho_ten'],
                'role_id' => $role->id,
                'trang_thai' => true,
            ]);

            $sinhVien = SinhVien::create([
                'user_id' => $user->id,
                'ma_sv' => $row['ma_sv'],
                'ho_ten' => $row['ho_ten'],
                'gioi_tinh' => in_array(($row['gioi_tinh'] ?? 'Nam'), ['Nam', 'Ná»¯', 'KhÃ¡c'], true) ? $row['gioi_tinh'] : 'Nam',
                'ngay_sinh' => $row['ngay_sinh'] ?? null,
                'so_dien_thoai' => $row['so_dien_thoai'] ?? null,
                'lop_id' => $lop->id,
                'khoa_id' => $lop->khoa_id,
                'khoa_hoc_id' => $khoaHocId,
                'trang_thai' => true,
            ]);

            return ['ok' => true, 'user_id' => $user->id, 'sinh_vien_id' => $sinhVien->id];
        });
    }

    private function detectDelimiter(string $path): string
    {
        $handle = fopen($path, 'r');
        $line = $handle ? (string) fgets($handle) : '';

        if ($handle) {
            fclose($handle);
        }

        return substr_count($line, ';') > substr_count($line, ',') ? ';' : ',';
    }
}
