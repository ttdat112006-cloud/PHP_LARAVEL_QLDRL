# Nghiep vu quan ly diem ren luyen

Tai lieu nay tom tat nghiep vu chinh tu file:

`CLB Tin hoc - Nghiep vu Phan mem quan ly diem ren luyen.docx`

Muc tieu cua tai lieu la lam chuan tham chieu khi phat trien du an Laravel nay. Khi them migration, model, controller, view, se bam theo cac luong ben duoi.

## 1. Muc tieu he thong

He thong quan ly diem ren luyen sinh vien theo hoc ky, bao gom:

- Ghi nhan diem ren luyen phat sinh tu hoat dong, nhiem vu, su kien.
- Tiep nhan diem hoc tap tu Phong Dao tao.
- Tong hop diem tam tinh va diem chinh thuc.
- Quan ly minh chung, lich su duyet, ly do tu choi/tra ve.
- Phan quyen theo vai tro va pham vi du lieu.
- Khoa ket qua sau khi Phong Cong tac sinh vien duyet chinh thuc.
- Xuat bao cao theo sinh vien, lop, khoa, nganh, khoa hoc, he dao tao va hoc ky.

## 2. Nguyen tac tinh diem

Diem cuoi hoc ky duoc hinh thanh tu hai nguon:

- Diem ren luyen tu hoat dong, nhiem vu, su kien.
- Diem hoc tap do Phong Dao tao cung cap.

Ty le mac dinh theo nghiep vu:

- Diem ren luyen: khoang 80%.
- Diem hoc tap: khoang 20%.

Ty le nay phai cau hinh duoc theo hoc ky hoac theo quy dinh nha truong. Khong hard-code truc tiep trong controller.

Moi diem cong/tru can co can cu:

- Hoat dong hoac tieu chi lien quan.
- Sinh vien lien quan.
- Thoi gian phat sinh.
- Nguoi xac nhan hoac nguoi duyet.
- Minh chung lien quan neu quy dinh yeu cau.
- Trang thai va lich su xu ly.

## 3. Vai tro nguoi dung

### Sinh vien

- Xem diem ca nhan.
- Dang ky/tham gia hoat dong.
- Diem danh neu hoat dong yeu cau.
- Tu danh gia phieu ren luyen.
- Nop minh chung.
- Theo doi trang thai duyet.
- Gui khieu nai hoac yeu cau xem xet.

### Don vi to chuc hoat dong

- Tao hoat dong, su kien, nhiem vu ren luyen.
- Khai bao doi tuong tham gia.
- Quan ly danh sach dang ky/tham gia.
- Xac nhan hoan thanh.
- De xuat cong diem.
- Cap nhat minh chung cap hoat dong neu can.

### Ban can su lop

- Ra soat diem ren luyen cua sinh vien trong lop.
- Kiem tra minh chung, hoat dong bat thuong, diem thieu.
- Xac nhan buoc dau va chuyen len co van hoc tap.

### Co van hoc tap

- Quan ly cac lop duoc phan cong.
- Kiem tra ket qua lop phu trach.
- Yeu cau bo sung minh chung hoac dieu chinh diem.
- Phe duyet va chuyen ket qua len Phong Cong tac sinh vien.

### Phong Cong tac sinh vien

- Quan ly quy dinh diem, bieu diem, dot danh gia.
- Duyet minh chung va diem cap cuoi.
- Xu ly khieu nai.
- Khoa ket qua chinh thuc.
- Xuat bao cao chinh thuc.

### Phong Dao tao

- Cung cap diem hoc tap theo hoc ky.
- Du lieu toi thieu: ma sinh vien, ho ten, lop, hoc ky, diem hoc tap hoac diem quy doi.
- He thong can kiem tra trung lap, sai lop, sinh vien khong ton tai, thieu diem.

### Quan tri he thong

- Quan ly tai khoan, vai tro, quyen.
- Quan ly danh muc nen tang.
- Cau hinh hoc ky, dot danh gia, bieu diem, ty le diem, quy trinh duyet.
- Theo doi nhat ky thao tac.

## 4. Doi tuong du lieu nen co

### Danh muc nen tang

- Sinh vien.
- Lop.
- Khoa.
- Nganh.
- Khoa hoc.
- He dao tao.
- Hoc ky.
- Nam hoc.
- Cau lac bo.
- Don vi/phong ban to chuc.
- Vai tro, quyen, pham vi du lieu.

### Nghiep vu hoat dong

- Hoat dong/su kien/nhiem vu ren luyen.
- Doi tuong tham gia hoat dong.
- Don vi to chuc.
- Dang ky tham gia.
- Diem danh/check-in.
- Cau hinh diem cong theo tieu chi.
- Diem cong sinh vien.
- Minh chung hoat dong.
- Phan cong nguoi xu ly hoat dong.

### Nghiep vu diem hoc ky

- Dot danh gia.
- Phieu danh gia.
- Chi tiet diem theo tieu chi.
- Diem hoc tap/diem quy doi.
- Quy tac tinh diem.
- Cau hinh ty le diem ren luyen/hoc tap.
- Cau hinh xep loai.

### Nghiep vu duyet va kiem soat

- Lich su duyet phieu.
- Lich su thay doi diem.
- Minh chung.
- Khieu nai.
- Lich su xu ly khieu nai.
- Khoa/mo khoa ket qua.
- Nhat ky he thong.
- Bao cao xuat file.

## 5. Trang thai nghiep vu chuan

Nen thong nhat trang thai theo mot bo gia tri ro rang. Neu hien tai database dang dung tieng Viet, tiep tuc dung tieng Viet nhung can gom lai thanh hang so trong model/service.

### Hoat dong

- `Nháp`
- `Đã công bố`
- `Đang diễn ra`
- `Đã kết thúc`
- `Đã tổng kết`
- `Đã hủy`

### Dang ky/tham gia hoat dong

- `Chưa đăng ký`
- `Đã đăng ký`
- `Có tham gia`
- `Vắng mặt`
- `Không đủ điều kiện cộng điểm`
- `Chờ xác nhận`
- `Đã xác nhận`

### Minh chung

- `Chờ duyệt`
- `Cần bổ sung`
- `Hợp lệ`
- `Không hợp lệ`

### Phieu diem ren luyen hoc ky

- `Tạm tính`
- `Chờ ban cán sự duyệt`
- `Chờ cố vấn duyệt`
- `Chờ CTSV duyệt`
- `Chính thức`
- `Đã khóa`
- `Trả về chỉnh sửa`

Trang thai hien tai trong code can duoc map:

- `Chưa nộp` -> `Tạm tính`
- `Đã nộp` -> `Chờ ban cán sự duyệt` hoac `Chờ cố vấn duyệt` tuy cau hinh co su dung BCS hay khong.
- `CV đã duyệt` -> `Chờ CTSV duyệt`
- `CTSV đã duyệt` -> `Chính thức`
- `Đã khóa` -> `Đã khóa`

## 6. Quy trinh hoat dong ren luyen

1. Don vi to chuc tao hoat dong.
2. Khai bao ten, thoi gian, dia diem, mo ta, doi tuong, diem du kien, dieu kien nhan diem, hinh thuc diem danh, yeu cau minh chung.
3. Hoat dong duoc cong bo.
4. Sinh vien thuoc pham vi duoc nhin thay va nhan thong bao.
5. Sinh vien dang ky hoac duoc them truc tiep vao danh sach.
6. He thong ghi nhan tham gia bang QR, danh sach diem danh, xac nhan nguoi phu trach hoac minh chung.
7. Don vi to chuc xac nhan hoan thanh.
8. Ho so hop le duoc phe duyet cong diem.
9. Diem duoc cong vao diem ren luyen tam tinh cua hoc ky.

## 7. Quy trinh hoat dong ngoai truong

1. Sinh vien khai bao hoat dong ngoai truong.
2. Nhap thong tin hoat dong, thoi gian, don vi to chuc ben ngoai, noi dung tham gia, diem de xuat.
3. Tai minh chung.
4. Nguoi co tham quyen kiem tra.
5. Ket qua xu ly:
   - Phe duyet cong diem.
   - Dieu chinh diem.
   - Yeu cau bo sung minh chung.
   - Tu choi va ghi ly do.
6. Luu lich su xu ly de sinh vien va nha truong doi chieu.

## 8. Quy trinh xet duyet cuoi hoc ky

1. He thong tong hop diem ren luyen tam tinh tu cac hoat dong da duyet.
2. He thong tiep nhan diem hoc tap tu Phong Dao tao.
3. He thong tinh diem tong hop theo ty le cau hinh.
4. Ban can su lop ra soat danh sach diem cua lop.
5. Ban can su lop xac nhan hoac tra ve/chuyen yeu cau bo sung.
6. Co van hoc tap kiem tra lop duoc phan cong.
7. Co van hoc tap phe duyet hoac tra ve/chuyen yeu cau bo sung.
8. Phong Cong tac sinh vien kiem tra cuoi.
9. Phong Cong tac sinh vien phe duyet chinh thuc.
10. Ket qua duoc khoa.
11. He thong cho phep xuat bao cao chinh thuc.

Moi buoc phai luu:

- Cap duyet.
- Hanh dong.
- Nguoi thuc hien.
- Thoi gian.
- Ghi chu/ly do.
- Diem truoc va diem sau neu co thay doi.

## 9. Khoa diem va dieu chinh sau khoa

Sau khi Phong Cong tac sinh vien khoa ket qua:

- Sinh vien chi duoc xem, khong duoc sua.
- Ban can su lop va co van hoc tap khong duoc sua truc tiep.
- Moi dieu chinh phai thong qua thao tac mo khoa co tham quyen.
- Mo khoa phai co ly do, nguoi mo, thoi gian mo.
- Sau khi dieu chinh phai ghi lich su diem truoc/sau.

## 10. Bao cao can co

- Diem ren luyen chi tiet tung sinh vien theo hoc ky.
- Tong hop diem theo lop.
- Tong hop diem theo khoa.
- Tong hop diem theo nganh.
- Tong hop diem theo khoa hoc.
- Tong hop diem theo he dao tao.
- Danh sach sinh vien thieu diem.
- Danh sach sinh vien thieu minh chung.
- Danh sach minh chung bi tu choi/can bo sung.
- Tinh trang xet duyet theo lop va cap duyet.
- Bao cao phuc vu hoc bong, khen thuong, canh bao, ky luat.

Bao cao chinh thuc chi duoc xuat khi quy trinh duyet cua lop da hoan tat va duoc Phong Cong tac sinh vien phe duyet.

## 11. Mapping voi code hien tai

### Da co

- `roles`, `permissions`, `users`.
- `khoa`, `khoa_hoc`, `lop`.
- `sinh_vien`, `co_van_hoc_tap`, `phan_cong_co_van`, `can_bo_ctsv`.
- `cau_lac_bo`, `su_kien`, `tham_gia_su_kien`.
- `bo_tieu_chi`, `tieu_chi`, `diem_toi_da`, `quy_tac_tinh_diem`.
- `dot_danh_gia`, `phieu_danh_gia`, `chi_tiet_danh_gia`.
- `minh_chung`, `khieu_nai`, `lich_su_duyet_phieu`, `lich_su_thay_doi_diem`.
- `khoa_ket_qua`, `lich_su_khoa_mo_ket_qua`.
- `thong_bao`, `nhat_ky_he_thong`, `bao_cao_xuat_file`.

### Can lam ro/bo sung

- Chuan hoa trang thai phieu danh gia theo luong nghiep vu moi.
- Tach diem ren luyen tu hoat dong va diem hoc tap thanh hai nguon ro rang.
- Them/cung co cau hinh ty le 80/20 theo hoc ky.
- Hoan thien import/dong bo diem hoc tap tu Phong Dao tao.
- Hoan thien luong hoat dong ngoai truong do sinh vien khai bao.
- Hoan thien luong BCS lop duyet rieng voi CVHT.
- Hoan thien co che yeu cau bo sung minh chung.
- Hoan thien chong cong diem trung cho cung mot hoat dong.
- Hoan thien bao cao chinh thuc sau khi khoa diem.

## 12. Thu tu trien khai de du an chi tiet hon

1. Chuan hoa hang so trang thai trong model/service.
2. Sua luong nop phieu va duyet phieu theo trang thai chuan.
3. Hoan thien BCS lop: danh sach lop, ra soat, xac nhan, tra ve.
4. Hoan thien CVHT: duyet lop duoc phan cong, yeu cau bo sung, ghi lich su diem.
5. Hoan thien CTSV: duyet cuoi, khoa ket qua, mo khoa co ly do.
6. Hoan thien hoat dong: doi tuong, dang ky, diem danh, minh chung, cong diem.
7. Hoan thien diem hoc tap: import, validate, cau hinh ty le, tinh tong hop.
8. Hoan thien bao cao va export.
9. Them test feature cho tung luong nghiep vu quan trong.

