<?php

namespace App\Http\Controllers;

use App\Services\FinancialReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r, FinancialReportService $svc)
    {
        $mode = in_array($r->query('mode'), ['daily', 'weekly', 'monthly', 'custom'], true) ? $r->query('mode') : 'monthly';
        try {
            $date = Carbon::parse($r->query('date', now()->toDateString()));
        } catch (\Throwable) {
            $date = now();
        }

        [$from, $to] = match ($mode) {
            'daily' => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
            'weekly' => [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()],
            'custom' => $svc->customRange($r),
            default => [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()],
        };

        $label = match ($mode) {
            'daily' => $from->translatedFormat('l, d F Y'),
            'monthly' => $from->translatedFormat('F Y'),
            default => $from->translatedFormat('d M Y').' – '.$to->translatedFormat('d M Y'),
        };

        return view('reports.index', [
            'mode' => $mode, 'date' => $date, 'from' => $from, 'to' => $to, 'label' => $label,
            'summary' => $svc->summary($from, $to),
            'daily' => $svc->daily($from, $to),
            'breakdown' => $svc->breakdown($from, $to),
        ]);
    }
}
