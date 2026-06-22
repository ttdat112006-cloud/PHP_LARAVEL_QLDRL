<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EventScoreApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_ctsv_approval_adds_event_score_to_student_sheet(): void
    {
        $ctsvRoleId = DB::table('roles')->insertGetId([
            'ma_role' => 'CTSV',
            'ten_role' => 'CTSV',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $studentRoleId = DB::table('roles')->insertGetId([
            'ma_role' => 'SV',
            'ten_role' => 'Sinh viên',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $ctsv = User::create([
            'username' => 'ctsv-test',
            'email' => 'ctsv@example.test',
            'password' => 'password',
            'ho_ten' => 'Cán bộ CTSV',
            'role_id' => $ctsvRoleId,
            'trang_thai' => true,
        ]);
        $studentUser = User::create([
            'username' => 'sv-test',
            'email' => 'student@example.test',
            'password' => 'password',
            'ho_ten' => 'Sinh viên',
            'role_id' => $studentRoleId,
            'trang_thai' => true,
        ]);

        $facultyId = DB::table('khoa')->insertGetId([
            'ma_khoa' => 'TEST',
            'ten_khoa' => 'Khoa Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $courseId = DB::table('khoa_hoc')->insertGetId([
            'ma_kh' => 'K26',
            'ten_kh' => 'Khóa 2026',
            'nam_bat_dau' => 2026,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $classId = DB::table('lop')->insertGetId([
            'ma_lop' => 'TEST01',
            'ten_lop' => 'Lớp Test',
            'khoa_id' => $facultyId,
            'khoa_hoc_id' => $courseId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $studentId = DB::table('sinh_vien')->insertGetId([
            'user_id' => $studentUser->id,
            'ma_sv' => 'SVTEST01',
            'ho_ten' => 'Sinh viên Test',
            'lop_id' => $classId,
            'khoa_id' => $facultyId,
            'khoa_hoc_id' => $courseId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $ruleId = DB::table('quy_tac_tinh_diem')->insertGetId([
            'ten_qt' => 'Quy tắc test',
            'created_by' => $ctsv->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $periodId = DB::table('dot_danh_gia')->insertGetId([
            'ma_dot' => 'DOT-TEST',
            'ten_dot' => 'Đợt test',
            'hoc_ky' => 'HK1_2026',
            'nam_hoc' => '2026-2027',
            'quy_tac_id' => $ruleId,
            'ngay_bat_dau' => '2026-06-01',
            'ngay_ket_thuc' => '2026-12-31',
            'created_by' => $ctsv->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $categoryId = DB::table('bo_tieu_chi')->insertGetId([
            'ma_btc' => 'BTC-TEST',
            'ten_btc' => 'Bộ tiêu chí test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $criterionId = DB::table('tieu_chi')->insertGetId([
            'bo_tc_id' => $categoryId,
            'ma_tc' => 'TC-TEST',
            'ten_tc' => 'Tham gia sự kiện',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('diem_toi_da')->insert([
            'tc_id' => $criterionId,
            'diem_max' => 10,
            'hoc_ky' => 'HK1_2026',
            'created_by' => $ctsv->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $sheetId = DB::table('phieu_danh_gia')->insertGetId([
            'dot_id' => $periodId,
            'sv_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $eventId = DB::table('su_kien')->insertGetId([
            'ma_sk' => 'SK-TEST',
            'ten_sk' => 'Sự kiện test',
            'ngay_to_chuc' => now(),
            'trang_thai' => 'Đã kết thúc',
            'trang_thai_quy_trinh' => 'Đã kết thúc',
            'dot_id' => $periodId,
            'created_by' => $ctsv->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('su_kien_diem_cong_sinh_vien')->insert([
            'sk_id' => $eventId,
            'sv_id' => $studentId,
            'tieu_chi_id' => $criterionId,
            'phieu_id' => $sheetId,
            'diem_de_xuat' => 5,
            'trang_thai' => 'Chờ CTSV duyệt',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($ctsv)
            ->post(route('admin.su_kien.score_approve', $eventId), [
                'hanh_dong' => 'duyet',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('chi_tiet_danh_gia', [
            'phieu_id' => $sheetId,
            'tc_id' => $criterionId,
            'diem_su_kien' => 5,
            'diem_sv' => 5,
        ]);
        $this->assertDatabaseHas('phieu_danh_gia', [
            'id' => $sheetId,
            'tong_diem_sv' => 5,
        ]);
    }
}
