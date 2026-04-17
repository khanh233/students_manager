<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;


// Nhóm các API quản lý sinh viên (Bài 7 trong tài liệu) [cite: 88, 91]
Route::prefix('students')->group(function () {
    
    // a) GET /api/students: Lấy danh sách toàn bộ sinh viên [cite: 92]
    Route::get('/', [StudentController::class, 'index']);
    
    // b) POST /api/students: Tạo mới sinh viên [cite: 93]
    Route::post('/', [StudentController::class, 'store']);
    
    // c) GET /api/students/{id}/subjects: Lấy danh sách môn học của 1 sinh viên [cite: 94]
    Route::get('/{id}/subjects', [StudentController::class, 'getSubjects']);
    
    // d) POST /api/students/{id}/register-subject/{subject_id}: Đăng ký môn học [cite: 95]
    Route::post('/{id}/register-subject/{subject_id}', [StudentController::class, 'register']);

});

// Các route bổ sung cho Bài 4 (Truy vấn nâng cao) [cite: 65, 66]
// Lấy danh sách sinh viên theo tên lớp (Ví dụ: /api/class/CNTT1/students) [cite: 67]
Route::get('/class/{className}/students', [StudentController::class, 'getStudentsByClass']);

// Đếm số lượng sinh viên theo từng lớp [cite: 69]
Route::get('/class-stats', [StudentController::class, 'getClassStats']);