<?php

namespace App\Http\Controllers;

use App\Http\Requests\JokeIndexRequest;
use App\Http\Services\JokeService;
use Illuminate\Http\JsonResponse;

class MainController extends Controller
{
    public function index(JokeIndexRequest $request, JokeService $jokeService): JsonResponse
    {
        $jokes = $jokeService->paginate($request->validated());

        return response()->json([
            'data' => $jokes->items(),
            'meta' => [
                'current_page' => $jokes->currentPage(),
                'per_page' => $jokes->perPage(),
                'total' => $jokes->total(),
                'last_page' => $jokes->lastPage(),
            ],
            'links' => [
                'first' => $jokes->url(1),
                'last' => $jokes->url($jokes->lastPage()),
                'prev' => $jokes->previousPageUrl(),
                'next' => $jokes->nextPageUrl(),
            ],
        ]);
    }
}
