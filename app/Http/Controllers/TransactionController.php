<?php

namespace App\Http\Controllers;

use App\Services\FinancialReportService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $r, FinancialReportService $svc)
    {
        [$from, $to, $period] = $svc->range($r);
        $kind = in_array($r->query('type'), ['income', 'expense'], true) ? $r->query('type') : null;

        $rows = $svc->transactionsQuery()
            ->whereBetween('transaction_date', [$from->toDateString(), $to->toDateString()])
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->orderByDesc('transaction_date')->orderByDesc('id')
            ->simplePaginate(15)->withQueryString();

        return view('transactions.index', [
            'rows' => $rows, 'kind' => $kind, 'from' => $from, 'to' => $to, 'period' => $period,
            'summary' => $svc->summary($from, $to),
        ]);
    }
}
