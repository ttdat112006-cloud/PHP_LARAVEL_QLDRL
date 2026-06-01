<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConductCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create school year and active evaluation term if not exists
        $namHocId = DB::table('nam_hoc')->insertGetId([
            'ten_nam_hoc' => '2025-2026',
            'nam_bat_dau' => 2025,
            'nam_ket_thuc' => 2026,
            'trang_thai' => 'hoat_dong',
        ]);

        $boTieuChiId = DB::table('bo_tieu_chi')->insertGetId([
            'nam_hoc_id' => $namHocId,
            'ten_bo_tieu_chi' => 'Bộ tiêu chí ĐGRL Cao đẳng CNTT TP.HCM (2025-2026)',
            'mo_ta' => 'Bộ tiêu chí rèn luyện áp dụng cho năm học 2025-2026',
            'phien_ban' => 1,
            'trang_thai' => 'hoat_dong',
        ]);

        DB::table('ky_danh_gia')->insert([
            'nam_hoc_id' => $namHocId,
            'bo_tieu_chi_id' => $boTieuChiId,
            'hoc_ky' => 'Học kỳ 1',
            'ten_ky_danh_gia' => 'Kỳ đánh giá rèn luyện Học kỳ 1 (2025-2026)',
            'ngay_bat_dau' => '2025-12-01',
            'ngay_ket_thuc' => '2026-06-30',
            'han_sinh_vien_tu_danh_gia' => '2026-06-15 23:59:59',
            'han_lop_duyet' => '2026-06-20 23:59:59',
            'han_co_van_duyet' => '2026-06-25 23:59:59',
            'han_pctsv_duyet' => '2026-06-30 23:59:59',
            'trang_thai' => 'dang_mo',
        ]);

        // 2. Helper to insert a criterion
        $insertCriteria = function ($ma, $ten, $diemToiDa, $diemToiThieu, $kieuTinh, $nguonDiem, $minhChung, $tuKhai, $chaId, $order, $capDo) use ($boTieuChiId) {
            return DB::table('tieu_chi')->insertGetId([
                'bo_tieu_chi_id' => $boTieuChiId,
                'tieu_chi_cha_id' => $chaId,
                'ma_tieu_chi' => $ma,
                'ten_tieu_chi' => $ten,
                'diem_toi_da' => $diemToiDa,
                'diem_toi_thieu' => $diemToiThieu,
                'kieu_tinh_diem' => $kieuTinh,
                'nguon_diem' => $nguonDiem,
                'bat_buoc_minh_chung' => $minhChung,
                'cho_phep_sinh_vien_tu_khai' => $tuKhai,
                'thu_tu' => $order,
                'cap_do' => $capDo,
                'trang_thai' => 'hoat_dong',
            ]);
        };

        // --- MỤC I ---
        $idI = $insertCriteria('MUC_I', 'I. Đánh giá về ý thức tham gia học tập', 30.00, 0.00, 'cong_diem', 'tong_hop', false, false, null, 1, 1);
        
        $insertCriteria('I.1', 'Ý thức, thái độ học tập: Có tinh thần học tập tích cực, vượt khó, phấn đấu vươn lên', 5.00, 0.00, 'cong_diem', 'tu_khai', false, true, $idI, 1, 2);
        
        $idI2 = $insertCriteria('I.2', 'Kết quả học tập: Điểm trung bình học kỳ', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idI, 2, 2);
        // Rules will auto-apply to I.2 based on GPA

        $insertCriteria('I.3', 'Chuyên cần: Đi học đầy đủ, đúng giờ, không vắng quá số tiết quy định', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idI, 3, 2);
        
        $insertCriteria('I.4', 'Tuân thủ quy chế thi: Không vi phạm quy chế phòng thi', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idI, 4, 2);
        
        $insertCriteria('I.5', 'Tham gia hoạt động ngoại khóa về học thuật, nghiên cứu khoa học', 3.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idI, 5, 2);
        
        $insertCriteria('I.6', 'Tham gia hội thảo, workshop, tọa đàm, kỹ năng mềm', 3.00, 0.00, 'cong_diem', 'he_thong', false, true, $idI, 6, 2);
        
        $insertCriteria('I.7', 'Tham quan thực tế doanh nghiệp / tập huấn do Nhà trường tổ chức', 2.00, 0.00, 'cong_diem', 'he_thong', false, true, $idI, 7, 2);
        
        $insertCriteria('I.8', 'Tham gia các cuộc thi học thuật do Khoa/Trường phát động', 3.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idI, 8, 2);

        // --- MỤC II ---
        $idII = $insertCriteria('MUC_II', 'II. Đánh giá về ý thức và kết quả chấp hành quy chế, nội quy trong nhà trường', 20.00, 0.00, 'cong_diem', 'tong_hop', false, false, null, 2, 1);
        
        $insertCriteria('II.1', 'Tham gia sinh hoạt lớp đầy đủ', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 1, 2);
        
        $insertCriteria('II.2', 'Đóng học phí đầy đủ và đúng hạn', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 2, 2);
        
        $insertCriteria('II.3', 'Đóng bảo hiểm y tế - bảo hiểm tai nạn đầy đủ theo quy định', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 3, 2);
        
        $insertCriteria('II.4', 'Tham gia Tuần lễ sinh hoạt công dân, Sinh hoạt đầu khóa đầy đủ', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 4, 2);
        
        $insertCriteria('II.5', 'Thực hiện khảo sát hoạt động giảng dạy đúng thời hạn quy định', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 5, 2);
        
        $insertCriteria('II.6', 'Chấp hành tốt pháp luật nhà nước và nội quy chung', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 6, 2);
        
        $insertCriteria('II.7', 'Thực hiện các khảo sát trực tuyến khác theo yêu cầu', 1.00, 0.00, 'cong_diem', 'he_thong', false, false, $idII, 7, 2);

        // --- MỤC III ---
        $idIII = $insertCriteria('MUC_III', 'III. Đánh giá về ý thức tham gia các hoạt động chính trị - xã hội, văn hóa, văn nghệ, thể thao', 20.00, 0.00, 'cong_diem', 'tong_hop', false, false, null, 3, 1);
        
        $insertCriteria('III.1', 'Tham gia các hoạt động phong trào Văn - Thể - Mỹ', 3.00, 0.00, 'cong_diem', 'he_thong', false, true, $idIII, 1, 2);
        
        $insertCriteria('III.2', 'Hoạt động Câu lạc bộ (Văn nghệ, Thể thao, Học thuật, Sở thích)', 2.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idIII, 2, 2);
        
        $insertCriteria('III.3', 'Là Cộng tác viên (CTV) hỗ trợ tích cực các hoạt động/sự kiện của Khoa/Trường', 2.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idIII, 3, 2);

        // --- MỤC IV ---
        $idIV = $insertCriteria('MUC_IV', 'IV. Đánh giá ý thức công dân trong quan hệ cộng đồng', 25.00, 0.00, 'cong_diem', 'tong_hop', false, false, null, 4, 1);
        
        $insertCriteria('IV.1', 'Chấp hành tốt các chính sách pháp luật và tuyên truyền trong cộng đồng', 2.00, 0.00, 'cong_diem', 'tu_khai', false, true, $idIV, 1, 2);
        
        $insertCriteria('IV.2', 'Tham gia tuần sinh hoạt công dân tích cực', 5.00, 0.00, 'cong_diem', 'he_thong', false, false, $idIV, 2, 2);
        
        $insertCriteria('IV.3', 'Tham gia các hoạt động tình nguyện trung hạn (Mùa hè xanh, Tiếp sức mùa thi...)', 10.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idIV, 3, 2);
        
        $insertCriteria('IV.4', 'Tham gia hiến máu tình nguyện', 4.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idIV, 4, 2);
        
        $insertCriteria('IV.5', 'Quyên góp, ủng hộ đồng bào khó khăn, hoạt động từ thiện', 1.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idIV, 5, 2);
        
        $insertCriteria('IV.6', 'Được biểu dương, khen thưởng cấp xã hội (có giấy khen, bằng khen ngoài trường)', 3.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idIV, 6, 2);
        
        $insertCriteria('IV.7', 'Vi phạm Luật an toàn giao thông, trật tự công cộng (bị báo cáo về trường)', 0.00, -5.00, 'tru_diem', 'he_thong', false, false, $idIV, 7, 2);

        // --- MỤC V ---
        $idV = $insertCriteria('MUC_V', 'V. Đánh giá về ý thức và kết quả tham gia phụ trách lớp, Đoàn - Hội', 10.00, 0.00, 'cong_diem', 'tong_hop', false, false, null, 5, 1);
        
        $insertCriteria('V.1', 'Ban chỉ huy cấp cao: Lớp trưởng, BCH Đoàn trường, BCH Hội sinh viên trường', 6.00, 0.00, 'cong_diem', 'he_thong', false, false, $idV, 1, 2);
        
        $insertCriteria('V.2', 'Ban chỉ huy cấp chi đoàn/lớp: Lớp phó, BCH Đoàn khoa, BCH Liên chi hội, BCH chi hội lớp', 4.00, 0.00, 'cong_diem', 'he_thong', false, false, $idV, 2, 2);
        
        $insertCriteria('V.3', 'Là Đảng viên hoặc Đối tượng Đảng thuộc Đảng Cộng Sản Việt Nam', 5.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idV, 3, 2);
        
        $insertCriteria('V.4', 'Đoàn viên TNCS Hồ Chí Minh', 2.00, 0.00, 'cong_diem', 'tu_khai', false, true, $idV, 4, 2);
        
        $insertCriteria('V.5', 'Hội viên Hội Sinh viên Việt Nam', 2.00, 0.00, 'cong_diem', 'tu_khai', false, true, $idV, 5, 2);
        
        $insertCriteria('V.6', 'Khen thưởng Đoàn - Hội cấp trường trở lên', 3.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idV, 6, 2);

        // --- MỤC VI ---
        $idVI = $insertCriteria('MUC_VI', 'VI. Đánh giá vượt khung (cộng trực tiếp vào tổng điểm rèn luyện)', 10.00, 0.00, 'cong_diem', 'tong_hop', false, false, null, 6, 1);
        
        $insertCriteria('VI.1', 'Đạt giải thưởng nghiên cứu khoa học hoặc cuộc thi lớn cấp Tỉnh/Thành phố trở lên', 10.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idVI, 1, 2);
        
        $insertCriteria('VI.2', 'Được biểu dương cấp Tỉnh về cứu người, bảo vệ pháp luật, danh hiệu Sinh viên 5 tốt', 10.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idVI, 2, 2);
        
        $insertCriteria('VI.3', 'Bằng khen cấp Trung ương về Đoàn - Hội', 10.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idVI, 3, 2);
        
        $insertCriteria('VI.4', 'Đạt giải thưởng nghiên cứu khoa học cấp Trường', 5.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idVI, 4, 2);
        
        $insertCriteria('VI.5', 'Sinh viên nghèo vượt khó học tập rèn luyện tốt', 5.00, 0.00, 'cong_diem', 'tu_khai', true, true, $idVI, 5, 2);
        
        // 3. Insert automatic rules for GPA (I.2)
        $idTieuChiI2 = DB::table('tieu_chi')->where('ma_tieu_chi', 'I.2')->value('id');
        
        DB::table('quy_tac_tinh_diem')->insert([
            ['tieu_chi_id' => $idTieuChiI2, 'ten_quy_tac' => 'GPA Xuất sắc (>= 3.6)', 'ma_du_lieu' => 'gpa', 'toan_tu' => '>=', 'gia_tri_so_sanh' => '3.6', 'diem_ket_qua' => 5.00, 'do_uu_tien' => 1, 'trang_thai' => 'hoat_dong'],
            ['tieu_chi_id' => $idTieuChiI2, 'ten_quy_tac' => 'GPA Giỏi (3.2 -> 3.59)', 'ma_du_lieu' => 'gpa', 'toan_tu' => '>=', 'gia_tri_so_sanh' => '3.2', 'diem_ket_qua' => 4.00, 'do_uu_tien' => 2, 'trang_thai' => 'hoat_dong'],
            ['tieu_chi_id' => $idTieuChiI2, 'ten_quy_tac' => 'GPA Khá (2.5 -> 3.19)', 'ma_du_lieu' => 'gpa', 'toan_tu' => '>=', 'gia_tri_so_sanh' => '2.5', 'diem_ket_qua' => 3.00, 'do_uu_tien' => 3, 'trang_thai' => 'hoat_dong'],
            ['tieu_chi_id' => $idTieuChiI2, 'ten_quy_tac' => 'GPA Trung bình nâng cao (kỳ này cao hơn kỳ trước)', 'ma_du_lieu' => 'gpa_nang_cao', 'toan_tu' => '=', 'gia_tri_so_sanh' => '1', 'diem_ket_qua' => 2.00, 'do_uu_tien' => 4, 'trang_thai' => 'hoat_dong'],
        ]);
        
        echo "Seeded training score criteria successfully!\n";
    }
}
