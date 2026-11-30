<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('isLogin', [AuthController::class, 'isLogin']);

    Route::middleware('jwt.auth')->group(function () {
        Route::get('user', [AuthController::class, 'user']);
        Route::get('user/roles', [AuthController::class, 'getUserRoles']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::prefix('user')->group(function () {
    Route::middleware('jwt.auth')->group(function () {
        Route::get('{id}', [UserController::class, 'getUserData']);
        Route::put('{id}', [UserController::class, 'editUserData']);
        Route::delete('{id}', [UserController::class, 'deleteUser']);
    });
});

Route::prefix('teacher')->middleware('jwt.auth')->group(function () {
    Route::get('/', [TeacherController::class, 'getTeacherList']);
});

Route::prefix('student')->middleware('jwt.auth')->group(function () {
    Route::get('/', [StudentController::class, 'getStudentList']);
});
