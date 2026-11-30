<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NewsAggregatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsApiController extends Controller
{
    public function index(Request $request, NewsAggregatorService $news): JsonResponse
    {
        $validated = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
            'category' => ['nullable', 'string', 'max:60'],
            'source' => ['nullable', 'string', 'max:100'],
            'region' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:160'],
            'sort' => ['nullable', 'in:latest,oldest'],
        ]);

        return $this->response($news->latest($validated));
    }

    public function latest(Request $request, NewsAggregatorService $news): JsonResponse
    {
        $request->merge(['sort' => 'latest']);

        return $this->index($request, $news);
    }

    public function breaking(Request $request, NewsAggregatorService $news): JsonResponse
    {
        $request->merge(['breaking' => true]);
        $validated = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        return $this->response($news->latest([...$validated, 'breaking' => true]));
    }

    public function category(Request $request, string $category, NewsAggregatorService $news): JsonResponse
    {
        $request->merge(['category' => $category]);

        return $this->index($request, $news);
    }

    public function search(Request $request, NewsAggregatorService $news): JsonResponse
    {
        $request->merge(['search' => $request->query('q')]);

        return $this->index($request, $news);
    }

    private function response(array $payload): JsonResponse
    {
        return response()->json([
            'source' => 'CargoTrace Global News',
            ...$payload,
        ])->header('Cache-Control', 'private, max-age=60');
    }
}
