<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ContactRequestRepository;
use Illuminate\Http\JsonResponse;

class MetricsController extends Controller
{
    public function __invoke(ContactRequestRepository $repository): JsonResponse
    {
        return response()->json([
            'data' => $repository->metrics(),
        ]);
    }
}
