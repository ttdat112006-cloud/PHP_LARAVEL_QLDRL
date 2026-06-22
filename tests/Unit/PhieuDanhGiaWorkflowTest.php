<?php

namespace Tests\Unit;

use App\Models\PhieuDanhGia;
use App\Services\PhieuDanhGiaService;
use PHPUnit\Framework\TestCase;

class PhieuDanhGiaWorkflowTest extends TestCase
{
    public function test_returned_sheet_can_be_edited_and_resubmitted(): void
    {
        $sheet = new PhieuDanhGia([
            'trang_thai' => PhieuDanhGia::TRANG_THAI_CHUA_NOP,
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_TRA_VE_CHINH_SUA,
        ]);

        $this->assertTrue((new PhieuDanhGiaService)->coTheNop($sheet));
    }

    public function test_submitted_sheet_cannot_be_edited_by_student(): void
    {
        $sheet = new PhieuDanhGia([
            'trang_thai' => PhieuDanhGia::TRANG_THAI_DA_NOP,
            'trang_thai_quy_trinh' => PhieuDanhGia::QUY_TRINH_CHO_CV_DUYET,
        ]);

        $this->assertFalse((new PhieuDanhGiaService)->coTheNop($sheet));
    }

    public function test_locked_sheet_is_always_recognized_as_locked(): void
    {
        $sheet = new PhieuDanhGia([
            'trang_thai' => PhieuDanhGia::TRANG_THAI_CTSV_DUYET,
            'da_khoa' => true,
        ]);

        $this->assertTrue($sheet->isLocked());
    }
}
