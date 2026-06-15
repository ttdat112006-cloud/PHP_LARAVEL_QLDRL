<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // ROLES - Vai trò hệ thống
        // =============================================
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('ma_role', 20)->unique();   // ADMIN, CTSV, CV, SV
            $table->string('ten_role', 100);
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });

        // =============================================
        // PERMISSIONS - Quyền hạn
        // =============================================
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('ma_permission', 100)->unique(); // sv.view, dot.create ...
            $table->string('ten_permission', 200);
            $table->string('module', 50)->nullable();       // SV, DOT, TC, CLB ...
            $table->timestamps();
        });

        // =============================================
        // ROLE_PERMISSIONS - Phân quyền
        // =============================================
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        // =============================================
        // USERS - Tài khoản đăng nhập
        // =============================================
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 100)->unique();
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('ho_ten', 150);
            $table->string('avatar', 300)->nullable();
            $table->foreignId('role_id')->constrained('roles');
            $table->boolean('trang_thai')->default(true);   // true=active
            $table->timestamp('last_login')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
