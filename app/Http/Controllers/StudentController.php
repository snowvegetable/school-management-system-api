<?php

namespace App\Http\Controllers;

use App\Services\StudentServices;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(
        private readonly StudentServices $studentServices
    )
    {
    }

    public  function getStudentList(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $data = $this->studentServices->getStudentList($perPage);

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
