<?php

namespace App\Http\Controllers;

use App\Services\FinancialReportService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r, FinancialReportService $svc)
    {
        [$from, $to, $period] = $svc->range($r);

        return view('dashboard.index', [
            'from' => $from, 'to' => $to, 'period' => $period,
            'summary' => $svc->summary($from, $to),
            'chart' => $svc->daily($from, $to),
            'target' => $svc->target($to),
            'recent' => $svc->recent(8),
        ]);
    }
}
