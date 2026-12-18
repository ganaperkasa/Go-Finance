<?php

namespace App\Http\Controllers;

use App\Models\Target;
use App\Services\FinancialReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    public function index(FinancialReportService $svc)
    {
        $targets = Target::where('period_type', 'MONTHLY')->orderByDesc('period_start')->limit(12)->get()
            ->map(fn ($t) => $svc->target($t->period_start) + ['id' => $t->id]);

        return view('targets.index', ['targets' => $targets, 'currentMonth' => now()->format('Y-m')]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'month' => ['required', 'date_format:Y-m'],
            'target_amount' => ['required', 'integer', 'min:1', 'max:99999999999'],
        ]);

        Target::updateOrCreate(
            ['period_type' => 'MONTHLY', 'period_start' => Carbon::createFromFormat('!Y-m', $d['month'])->toDateString()],
            ['target_amount' => $d['target_amount']]
        );

        return back()->with('status', 'Target tersimpan.');
    }

    public function destroy(Target $target)
    {
        $target->delete();

        return back()->with('status', 'Target dihapus.');
    }
}
