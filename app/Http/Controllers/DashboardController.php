<?php

namespace App\Http\Controllers;

use App\Services\DashboardCteService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardCteService $dashboardCteService)
    {
    }

    public function index(): View
    {
        $dbError = null;

        try {
            $dashboard = $this->dashboardCteService->dashboardData();
        } catch (Throwable $exception) {
            $dashboard = DashboardCteService::emptyDashboard();
            $dbError = $exception->getMessage();
        }

        return view('dashboard.index', [
            'dashboard' => $dashboard,
            'dbError' => $dbError,
        ]);
    }

    public function summaryApi(): JsonResponse
    {
        return response()->json($this->dashboardCteService->dashboardData());
    }
}
