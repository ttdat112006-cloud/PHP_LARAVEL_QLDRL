# Database Design - He thong quan ly diem ren luyen sinh vien

Tai lieu nay duoc viet lai theo cac migration hien co trong `database/migrations`.

Quy uoc chung:

- Ung dung chay Laravel 13, PHP 8.3.
- Cac bang nghiep vu dung UUID lam khoa chinh.
- Cac bang he thong mac dinh cua Laravel co the dung khoa chinh string hoac big integer.
- Co real foreign key constraints trong migration de cong cu quan tri CSDL hien thi duoc quan he.
- Du an dang target MySQL qua `.env`; kieu `jsonb` trong migration can duoc kiem tra khi chay migration tren MySQL.

## Tom tat ten bang va chu thich

| Bang | Chu thich tieng Viet |
| --- | --- |
| `roles` | Vai tro nguoi dung |
| `faculties` | Khoa / don vi dao tao |
| `classes` | Lop hoc |
| `users` | Tai khoan nguoi dung |
| `password_reset_tokens` | Token dat lai mat khau |
| `sessions` | Phien dang nhap nguoi dung |
| `cache` | Du lieu cache cua Laravel |
| `cache_locks` | Khoa cache cua Laravel |
| `jobs` | Hang doi job cua Laravel |
| `job_batches` | Nhom job xu ly hang loat |
| `failed_jobs` | Job that bai |
| `semesters` | Hoc ky |
| `conduct_categories` | Nhom tieu chi diem ren luyen |
| `conduct_criteria` | Tieu chi cham diem ren luyen |
| `criteria_score_rules` | Quy tac tinh diem tu dong |
| `activities` | Hoat dong / su kien |
| `activity_conduct_mapping` | Anh xa hoat dong voi tieu chi diem |
| `activity_participants` | Sinh vien tham gia hoat dong |
| `evidences` | Minh chung diem ren luyen |
| `conduct_score_reports` | Phieu tong hop diem ren luyen |
| `conduct_score_details` | Chi tiet diem theo tung tieu chi |
| `approvals` | Lich su phe duyet phieu diem |
| `academic_results` | Ket qua hoc tap phuc vu tinh diem |
| `tuition_payments` | Trang thai dong hoc phi |
| `insurance_status` | Trang thai bao hiem |
| `surveys` | Khao sat sinh vien |
| `qr_sessions` | Phien QR check-in |
| `qr_logs` | Lich su quet QR |
| `notifications` | Thong bao nguoi dung |
| `audit_logs` | Nhat ky thao tac he thong |
| `system_configs` | Cau hinh he thong |

## 1. `roles` - Vai tro nguoi dung

Luu danh sach vai tro trong he thong.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `code` | string(50) | Unique, not null |
| `name` | string(100) | Not null |
| `description` | text | Nullable |
| `created_at` | timestamp | Default current timestamp |

## 2. `faculties` - Khoa / don vi dao tao

Luu thong tin khoa.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `faculty_code` | string(20) | Unique, nullable |
| `faculty_name` | string | Not null |
| `created_at` | timestamp | Default current timestamp |

## 3. `classes` - Lop hoc

Luu thong tin lop va co van hoc tap phu trach lop.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `class_code` | string(50) | Unique, nullable |
| `class_name` | string | Not null |
| `faculty_id` | foreign uuid | References `faculties(id)`, restrict on delete |
| `advisor_id` | uuid | Nullable, references `users(id)`, null on delete |
| `created_at` | timestamp | Default current timestamp |

## 4. `users` - Tai khoan nguoi dung

Luu thong tin nguoi dung, bao gom sinh vien, co van, can bo va quan tri vien.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_code` | string(50) | Unique, nullable |
| `fullname` | string | Not null |
| `email` | string | Unique, not null |
| `email_verified_at` | timestamp | Nullable |
| `password_hash` | text | Not null |
| `phone` | string(20) | Nullable |
| `gender` | small integer | Nullable |
| `dob` | date | Nullable |
| `avatar_url` | text | Nullable |
| `role_id` | foreign uuid | References `roles(id)`, restrict on delete |
| `class_id` | foreign uuid | Nullable, references `classes(id)`, null on delete |
| `faculty_id` | foreign uuid | Nullable, references `faculties(id)`, null on delete |
| `status` | string(20) | Default `ACTIVE` |
| `remember_token` | string(100) | Nullable |
| `created_at` | timestamp | Nullable, Laravel timestamps |
| `updated_at` | timestamp | Nullable, Laravel timestamps |

Indexes:

- `idx_users_email` on `email`
- `idx_users_student_code` on `student_code`
- `idx_users_class_id` on `class_id`

## 5. `password_reset_tokens` - Token dat lai mat khau

Bang mac dinh cua Laravel de luu token reset password theo email.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `email` | string | Primary key |
| `token` | string | Not null |
| `created_at` | timestamp | Nullable |

## 6. `sessions` - Phien dang nhap nguoi dung

Bang session database cua Laravel.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | string | Primary key |
| `user_id` | foreign uuid | Nullable, references `users(id)`, null on delete, indexed |
| `ip_address` | string(45) | Nullable |
| `user_agent` | text | Nullable |
| `payload` | long text | Not null |
| `last_activity` | integer | Indexed |

## 7. `cache` - Du lieu cache cua Laravel

Luu key-value cache.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `key` | string | Primary key |
| `value` | medium text | Not null |
| `expiration` | big integer | Indexed |

## 8. `cache_locks` - Khoa cache cua Laravel

Luu lock de tranh tranh chap khi thao tac cache.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `key` | string | Primary key |
| `owner` | string | Not null |
| `expiration` | big integer | Indexed |

## 9. `jobs` - Hang doi job cua Laravel

Luu job cho queue worker.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | big integer unsigned | Primary key, auto increment |
| `queue` | string | Indexed |
| `payload` | long text | Not null |
| `attempts` | unsigned small integer | Not null |
| `reserved_at` | unsigned integer | Nullable |
| `available_at` | unsigned integer | Not null |
| `created_at` | unsigned integer | Not null |

## 10. `job_batches` - Nhom job xu ly hang loat

Luu trang thai batch job.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | string | Primary key |
| `name` | string | Not null |
| `total_jobs` | integer | Not null |
| `pending_jobs` | integer | Not null |
| `failed_jobs` | integer | Not null |
| `failed_job_ids` | long text | Not null |
| `options` | medium text | Nullable |
| `cancelled_at` | integer | Nullable |
| `created_at` | integer | Not null |
| `finished_at` | integer | Nullable |

## 11. `failed_jobs` - Job that bai

Luu thong tin job xu ly that bai.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | big integer unsigned | Primary key, auto increment |
| `uuid` | string | Unique |
| `connection` | string | Not null |
| `queue` | string | Not null |
| `payload` | long text | Not null |
| `exception` | long text | Not null |
| `failed_at` | timestamp | Default current timestamp |

Indexes:

- Index on `connection`, `queue`, `failed_at`

## 12. `semesters` - Hoc ky

Luu thong tin hoc ky va nam hoc.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `semester_name` | string(100) | Not null |
| `school_year` | string(20) | Not null |
| `start_date` | date | Not null |
| `end_date` | date | Not null |
| `is_active` | boolean | Default `false` |
| `created_at` | timestamp | Default current timestamp |

## 13. `conduct_categories` - Nhom tieu chi diem ren luyen

Luu cac nhom tieu chi lon trong thang diem ren luyen.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `code` | string(50) | Unique, nullable |
| `name` | string | Not null |
| `max_score` | integer | Not null |
| `weight_percent` | decimal(5,2) | Default `0` |
| `display_order` | integer | Default `0` |
| `is_active` | boolean | Default `true` |

## 14. `conduct_criteria` - Tieu chi cham diem ren luyen

Luu tung tieu chi diem ren luyen, co ho tro tieu chi cha - con.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `category_id` | foreign uuid | References `conduct_categories(id)`, restrict on delete |
| `parent_id` | foreign uuid | Nullable, references `conduct_criteria(id)`, restrict on delete |
| `code` | string(50) | Unique, nullable |
| `title` | text | Not null |
| `description` | text | Nullable |
| `max_score` | integer | Not null |
| `auto_calculate` | boolean | Default `false` |
| `requires_evidence` | boolean | Default `false` |
| `display_order` | integer | Default `0` |
| `is_active` | boolean | Default `true` |
| `created_at` | timestamp | Default current timestamp |

## 15. `criteria_score_rules` - Quy tac tinh diem tu dong

Luu dieu kien va diem cong/tru tu dong cho tieu chi.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `criteria_id` | foreign uuid | References `conduct_criteria(id)`, restrict on delete |
| `condition_type` | string(50) | Not null |
| `condition_operator` | string(20) | Not null |
| `condition_value` | string | Not null |
| `score_value` | decimal(5,2) | Not null |
| `created_at` | timestamp | Default current timestamp |

Vi du: `GPA >= 3.6` thi cong `5` diem.

## 16. `activities` - Hoat dong / su kien

Luu thong tin hoat dong, su kien va cau hinh diem lien quan.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `title` | string | Not null |
| `description` | text | Nullable |
| `organizer_id` | foreign uuid | References `users(id)`, restrict on delete |
| `semester_id` | foreign uuid | References `semesters(id)`, restrict on delete |
| `activity_type` | string(50) | Not null |
| `start_time` | timestamp | Not null |
| `end_time` | timestamp | Not null |
| `location` | string | Nullable |
| `qr_code` | text | Nullable |
| `max_participants` | integer | Nullable |
| `requires_approval` | boolean | Default `true` |
| `status` | string(20) | Default `PENDING` |
| `created_at` | timestamp | Default current timestamp |

Indexes:

- `idx_activities_semester` on `semester_id`
- `idx_activities_status` on `status`
- `idx_activities_start_time` on `start_time`

## 17. `activity_conduct_mapping` - Anh xa hoat dong voi tieu chi diem

Luu diem ma mot hoat dong dong gop vao tieu chi ren luyen.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `activity_id` | foreign uuid | References `activities(id)`, cascade on delete |
| `criteria_id` | foreign uuid | References `conduct_criteria(id)`, restrict on delete |
| `score` | decimal(5,2) | Not null |

## 18. `activity_participants` - Sinh vien tham gia hoat dong

Luu danh sach sinh vien dang ky/tham gia hoat dong va trang thai diem danh.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `activity_id` | foreign uuid | References `activities(id)`, cascade on delete |
| `student_id` | foreign uuid | References `users(id)`, cascade on delete |
| `attendance_status` | string(20) | Default `PENDING` |
| `checkin_time` | timestamp | Nullable |
| `checkout_time` | timestamp | Nullable |
| `approved_by` | foreign uuid | Nullable, references `users(id)`, null on delete |
| `approved_at` | timestamp | Nullable |
| `note` | text | Nullable |
| `created_at` | timestamp | Default current timestamp |

Constraints:

- Unique on `activity_id`, `student_id`

## 19. `evidences` - Minh chung diem ren luyen

Luu tep minh chung do sinh vien tai len hoac minh chung lien quan hoat dong.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_id` | foreign uuid | References `users(id)`, restrict on delete |
| `criteria_id` | foreign uuid | References `conduct_criteria(id)`, restrict on delete |
| `activity_id` | foreign uuid | Nullable, references `activities(id)`, null on delete |
| `file_url` | text | Not null |
| `description` | text | Nullable |
| `status` | string(20) | Default `PENDING` |
| `verified_by` | foreign uuid | Nullable, references `users(id)`, null on delete |
| `verified_at` | timestamp | Nullable |
| `uploaded_at` | timestamp | Default current timestamp |

## 20. `conduct_score_reports` - Phieu tong hop diem ren luyen

Luu phieu diem ren luyen tong theo sinh vien va hoc ky.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_id` | foreign uuid | References `users(id)`, restrict on delete |
| `semester_id` | foreign uuid | References `semesters(id)`, restrict on delete |
| `total_score` | decimal(5,2) | Default `0` |
| `final_rank` | string(50) | Nullable |
| `status` | string(20) | Default `DRAFT` |
| `student_submitted_at` | timestamp | Nullable |
| `class_approved_at` | timestamp | Nullable |
| `advisor_approved_at` | timestamp | Nullable |
| `ctsv_approved_at` | timestamp | Nullable |
| `created_at` | timestamp | Default current timestamp |

Constraints and indexes:

- Unique on `student_id`, `semester_id`
- `idx_reports_student` on `student_id`
- `idx_reports_semester` on `semester_id`
- `idx_reports_status` on `status`

## 21. `conduct_score_details` - Chi tiet diem theo tung tieu chi

Luu diem tu cham, diem he thong, diem lop va diem cuoi cung cho tung tieu chi.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `report_id` | foreign uuid | References `conduct_score_reports(id)`, cascade on delete |
| `criteria_id` | foreign uuid | References `conduct_criteria(id)`, restrict on delete |
| `self_score` | decimal(5,2) | Default `0` |
| `system_score` | decimal(5,2) | Default `0` |
| `class_score` | decimal(5,2) | Default `0` |
| `final_score` | decimal(5,2) | Default `0` |
| `evidence_id` | foreign uuid | Nullable, references `evidences(id)`, null on delete |
| `note` | text | Nullable |
| `created_at` | timestamp | Default current timestamp |

## 22. `approvals` - Lich su phe duyet phieu diem

Luu cac thao tac phe duyet, tu choi hoac tra lai phieu diem.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `report_id` | foreign uuid | References `conduct_score_reports(id)`, cascade on delete |
| `approver_id` | foreign uuid | References `users(id)`, restrict on delete |
| `role_code` | string(50) | Not null |
| `action` | string(20) | Not null |
| `comment` | text | Nullable |
| `created_at` | timestamp | Default current timestamp |

## 23. `academic_results` - Ket qua hoc tap phuc vu tinh diem

Luu diem hoc tap va cac chi so co the dung de tinh diem ren luyen tu dong.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_id` | foreign uuid | References `users(id)`, restrict on delete |
| `semester_id` | foreign uuid | References `semesters(id)`, restrict on delete |
| `gpa` | decimal(3,2) | Default `0` |
| `attendance_rate` | decimal(5,2) | Default `0` |
| `exam_violations` | integer | Default `0` |
| `conduct_warning` | boolean | Default `false` |
| `imported_at` | timestamp | Default current timestamp |

Constraints:

- Unique on `student_id`, `semester_id`

## 24. `tuition_payments` - Trang thai dong hoc phi

Luu trang thai dong hoc phi cua sinh vien theo hoc ky.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_id` | foreign uuid | References `users(id)`, restrict on delete |
| `semester_id` | foreign uuid | References `semesters(id)`, restrict on delete |
| `paid_on_time` | boolean | Default `false` |
| `paid_at` | timestamp | Nullable |

## 25. `insurance_status` - Trang thai bao hiem

Luu trang thai tham gia bao hiem cua sinh vien theo hoc ky.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_id` | foreign uuid | References `users(id)`, restrict on delete |
| `semester_id` | foreign uuid | References `semesters(id)`, restrict on delete |
| `has_insurance` | boolean | Default `false` |
| `updated_at` | timestamp | Default current timestamp |

## 26. `surveys` - Khao sat sinh vien

Luu trang thai hoan thanh khao sat cua sinh vien theo hoc ky.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `student_id` | foreign uuid | References `users(id)`, restrict on delete |
| `semester_id` | foreign uuid | References `semesters(id)`, restrict on delete |
| `survey_type` | string(100) | Not null |
| `completed` | boolean | Default `false` |
| `completed_at` | timestamp | Nullable |

## 27. `qr_sessions` - Phien QR check-in

Luu ma QR theo hoat dong de sinh vien check-in.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `activity_id` | foreign uuid | References `activities(id)`, cascade on delete |
| `qr_token` | string | Unique |
| `expired_at` | timestamp | Not null |
| `created_by` | foreign uuid | References `users(id)`, restrict on delete |
| `created_at` | timestamp | Default current timestamp |

## 28. `qr_logs` - Lich su quet QR

Luu lich su quet QR cua sinh vien.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `qr_session_id` | foreign uuid | References `qr_sessions(id)`, cascade on delete |
| `student_id` | foreign uuid | References `users(id)`, cascade on delete |
| `scanned_at` | timestamp | Default current timestamp |
| `device_info` | text | Nullable |
| `ip_address` | string(100) | Nullable |

## 29. `notifications` - Thong bao nguoi dung

Luu thong bao gui den tung nguoi dung.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `user_id` | foreign uuid | References `users(id)`, cascade on delete |
| `title` | string | Not null |
| `content` | text | Not null |
| `is_read` | boolean | Default `false` |
| `created_at` | timestamp | Default current timestamp |

## 30. `audit_logs` - Nhat ky thao tac he thong

Luu lich su thao tac va du lieu truoc/sau khi thay doi.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `user_id` | foreign uuid | Nullable, references `users(id)`, null on delete |
| `action` | string | Not null |
| `table_name` | string | Not null |
| `record_id` | uuid | Nullable |
| `old_data` | jsonb | Nullable |
| `new_data` | jsonb | Nullable |
| `created_at` | timestamp | Default current timestamp |

## 31. `system_configs` - Cau hinh he thong

Luu cac cau hinh dong cua he thong.

| Cot | Kieu du lieu | Rang buoc / mac dinh |
| --- | --- | --- |
| `id` | uuid | Primary key |
| `config_key` | string(100) | Unique, nullable |
| `config_value` | text | Not null |
| `description` | text | Nullable |
| `updated_at` | timestamp | Default current timestamp |

Vi du:

- `MAX_CONDUCT_SCORE = 100`
- `ACTIVITY_WEIGHT = 80`
- `ACADEMIC_WEIGHT = 20`

## Thu tu tao bang theo migration

1. `roles`
2. `faculties`
3. `classes`
4. `users`
5. Them foreign key `classes.advisor_id -> users.id`
6. `password_reset_tokens`
7. `sessions`
8. `cache`
9. `cache_locks`
10. `jobs`
11. `job_batches`
12. `failed_jobs`
13. `semesters`
14. `conduct_categories`
15. `conduct_criteria`
16. `criteria_score_rules`
17. `activities`
18. `activity_conduct_mapping`
19. `activity_participants`
20. `evidences`
21. `conduct_score_reports`
22. `conduct_score_details`
23. `approvals`
24. `academic_results`
25. `tuition_payments`
26. `insurance_status`
27. `surveys`
28. `qr_sessions`
29. `qr_logs`
30. `notifications`
31. `audit_logs`
32. `system_configs`

## Quan he khoa ngoai

| Bang | Cot | Tham chieu | On delete |
| --- | --- | --- | --- |
| `classes` | `faculty_id` | `faculties(id)` | Restrict |
| `classes` | `advisor_id` | `users(id)` | Set null |
| `users` | `role_id` | `roles(id)` | Restrict |
| `users` | `class_id` | `classes(id)` | Set null |
| `users` | `faculty_id` | `faculties(id)` | Set null |
| `sessions` | `user_id` | `users(id)` | Set null |
| `conduct_criteria` | `category_id` | `conduct_categories(id)` | Restrict |
| `conduct_criteria` | `parent_id` | `conduct_criteria(id)` | Restrict |
| `criteria_score_rules` | `criteria_id` | `conduct_criteria(id)` | Restrict |
| `activities` | `organizer_id` | `users(id)` | Restrict |
| `activities` | `semester_id` | `semesters(id)` | Restrict |
| `activity_conduct_mapping` | `activity_id` | `activities(id)` | Cascade |
| `activity_conduct_mapping` | `criteria_id` | `conduct_criteria(id)` | Restrict |
| `activity_participants` | `activity_id` | `activities(id)` | Cascade |
| `activity_participants` | `student_id` | `users(id)` | Cascade |
| `activity_participants` | `approved_by` | `users(id)` | Set null |
| `evidences` | `student_id` | `users(id)` | Restrict |
| `evidences` | `criteria_id` | `conduct_criteria(id)` | Restrict |
| `evidences` | `activity_id` | `activities(id)` | Set null |
| `evidences` | `verified_by` | `users(id)` | Set null |
| `conduct_score_reports` | `student_id` | `users(id)` | Restrict |
| `conduct_score_reports` | `semester_id` | `semesters(id)` | Restrict |
| `conduct_score_details` | `report_id` | `conduct_score_reports(id)` | Cascade |
| `conduct_score_details` | `criteria_id` | `conduct_criteria(id)` | Restrict |
| `conduct_score_details` | `evidence_id` | `evidences(id)` | Set null |
| `approvals` | `report_id` | `conduct_score_reports(id)` | Cascade |
| `approvals` | `approver_id` | `users(id)` | Restrict |
| `academic_results` | `student_id` | `users(id)` | Restrict |
| `academic_results` | `semester_id` | `semesters(id)` | Restrict |
| `tuition_payments` | `student_id` | `users(id)` | Restrict |
| `tuition_payments` | `semester_id` | `semesters(id)` | Restrict |
| `insurance_status` | `student_id` | `users(id)` | Restrict |
| `insurance_status` | `semester_id` | `semesters(id)` | Restrict |
| `surveys` | `student_id` | `users(id)` | Restrict |
| `surveys` | `semester_id` | `semesters(id)` | Restrict |
| `qr_sessions` | `activity_id` | `activities(id)` | Cascade |
| `qr_sessions` | `created_by` | `users(id)` | Restrict |
| `qr_logs` | `qr_session_id` | `qr_sessions(id)` | Cascade |
| `qr_logs` | `student_id` | `users(id)` | Cascade |
| `notifications` | `user_id` | `users(id)` | Cascade |
| `audit_logs` | `user_id` | `users(id)` | Set null |
