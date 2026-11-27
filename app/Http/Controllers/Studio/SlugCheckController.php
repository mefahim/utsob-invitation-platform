<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Services\Studio\SlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlugCheckController extends Controller
{
    public function __construct(
        protected SlugService $slugService
    ) {}

    /**
     * Check availability of a proposed slug.
     */
    public function check(Request $request): JsonResponse
    {
        $slug = (string) $request->query('slug', '');
        $excludeEventId = $request->query('event_id') ? (int) $request->query('event_id') : null;

        $result = $this->slugService->checkSlug($slug, $excludeEventId);

        return response()->json($result);
    }
}
