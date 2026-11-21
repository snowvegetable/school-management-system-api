<?php

namespace App\Http\Controllers;

use App\Services\TeacherService;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function __construct(
        private TeacherService $teacherService
    ) {}

    public function getTeacherList()
    {
        $data = $this->teacherService->getTeacherList();

        return response()->json([
            'message' => '取得成功',
            'data' => [
                'teacher' => $data
            ]
        ]);
    }
}
