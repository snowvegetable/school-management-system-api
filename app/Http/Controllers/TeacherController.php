<?php

namespace App\Http\Controllers;

use App\Services\TeacherService;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function __construct(
        private TeacherService $teacherService
    ) {}

    public function getTeacherList(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $data = $this->teacherService->getTeacherList($perPage);
        
        return response()->json([
            'message' => '取得成功',
            'data' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'last_page' => $data->lastPage()
            ]
        ]);
    }
}
