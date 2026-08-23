<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected DashboardService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $stats = $this->service->getStats($request->user());
        return $this->success($stats);
    }
}
