<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\JsonResponse;

class TodoController extends Controller
{
    public function index(): JsonResponse
    {
        $todos = Todo::latest()->get(['id', 'title', 'is_done', 'created_at']);

        return response()->json(['data' => $todos]);
    }
}
