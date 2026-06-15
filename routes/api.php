<?php

use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------|
| API Routes - chỉ giữ lại login/logout Sanctum và user info
|--------------------------------------------------------------------------|
*/

Route::post('/login', [WebAuthController::class, 'login'])->name('api.login');
