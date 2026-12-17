<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    /**
     * Menampilkan dashboard dengan statistik dinamis dari database.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $data = $this->dashboardService->getDashboardData($user);

        return view('dashboard.index', [
            'user' => $user,
            ...$data,
        ]);
    }
}
