<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Income;
use App\Models\Target;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialReportService
{
    public const PERIODS = ['today' => 'Hari ini', 'week' => 'Minggu ini', 'month' => 'Bulan ini', 'custom' => 'Kustom'];

    public function range(Request $r): array
    {
        $p = (string) $r->query('period');
        $period = isset(self::PERIODS[$p]) ? $p : 'month';
        $now = Carbon::now();

        [$from, $to] = match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'custom' => $this->customRange($r),
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        };

        return [$from, $to, $period];
    }

    public function customRange(Request $r): array
    {
        $now = Carbon::now();
        try {
            $from = Carbon::parse($r->query('from', $now->toDateString()))->startOfDay();
            $to = Carbon::parse($r->query('to', $now->toDateString()))->endOfDay();
        } catch (\Throwable) {
            return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
        }
        if ($to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }
        if ($from->diffInDays($to) > 366) {
            $to = $from->copy()->addDays(366)->endOfDay();
        }

        return [$from, $to];
    }

    public function summary(Carbon $f, Carbon $t): array
    {
        $range = [$f->toDateString(), $t->toDateString()];
        $inc = Income::whereBetween('transaction_date', $range);
        $income = (int) (clone $inc)->sum('amount');

        $nonBonus = (clone $inc)->where('income_type', '!=', 'BONUS');
        $orders = (int) (clone $nonBonus)->sum('order_count');
        $orderIncome = (int) (clone $nonBonus)->where('order_count', '>', 0)->sum('amount');
        $expense = (int) Expense::whereBetween('transaction_date', $range)->sum('amount');

        return [
            'income' => $income,
            'expense' => $expense,
            'profit' => $income - $expense,
            'orders' => $orders,
            'avg' => $orders > 0 ? (int) round($orderIncome / $orders) : null,
        ];
    }

    public function profit(Carbon $f, Carbon $t): int
    {
        $range = [$f->toDateString(), $t->toDateString()];

        return (int) Income::whereBetween('transaction_date', $range)->sum('amount')
            - (int) Expense::whereBetween('transaction_date', $range)->sum('amount');
    }

    public function daily(Carbon $f, Carbon $t): array
    {
        $range = [$f->toDateString(), $t->toDateString()];
        $inc = Income::whereBetween('transaction_date', $range)
            ->selectRaw('transaction_date as d, SUM(amount) as total')->groupBy('transaction_date')->pluck('total', 'd');
        $exp = Expense::whereBetween('transaction_date', $range)
            ->selectRaw('transaction_date as d, SUM(amount) as total')->groupBy('transaction_date')->pluck('total', 'd');

        $labels = $dates = $incomeSeries = $expenseSeries = [];
        foreach (CarbonPeriod::create($f->copy()->startOfDay(), $t->copy()->startOfDay()) as $day) {
            $k = $day->toDateString();
            $dates[] = $k;
            $labels[] = $day->translatedFormat('d M');
            $incomeSeries[] = (int) ($inc[$k] ?? 0);
            $expenseSeries[] = (int) ($exp[$k] ?? 0);
        }

        return ['labels' => $labels, 'dates' => $dates, 'income' => $incomeSeries, 'expense' => $expenseSeries];
    }

    public function breakdown(Carbon $f, Carbon $t): array
    {
        $range = [$f->toDateString(), $t->toDateString()];

        $services = Income::whereBetween('transaction_date', $range)
            ->selectRaw('service_type as name, SUM(amount) as total, SUM(order_count) as orders')
            ->groupBy('service_type')->orderByDesc('total')->get();

        $categories = Expense::join('categories', 'categories.id', '=', 'expenses.category_id')
            ->whereBetween('expenses.transaction_date', $range)
            ->selectRaw('categories.name as name, SUM(expenses.amount) as total')
            ->groupBy('categories.name')->orderByDesc('total')->get();

        return compact('services', 'categories');
    }

    public function target(Carbon $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();
        $amount = (int) Target::where('period_type', 'MONTHLY')->whereDate('period_start', $start->toDateString())->value('target_amount');
        $actual = $this->profit($start, $end);

        return [
            'month' => $start,
            'target' => $amount,
            'actual' => $actual,
            'percent' => $amount > 0 ? round($actual / $amount * 100, 1) : null,
        ];
    }

    /** Gabungan pendapatan + pengeluaran aktif dalam satu query. */
    public function transactionsQuery(): Builder
    {
        $inc = DB::table('incomes')->whereNull('deleted_at')
            ->selectRaw("id, transaction_date, 'income' as kind, income_type, service_type as label, description, amount, order_count");

        $exp = DB::table('expenses')->join('categories', 'categories.id', '=', 'expenses.category_id')
            ->whereNull('expenses.deleted_at')
            ->selectRaw("expenses.id as id, expenses.transaction_date, 'expense' as kind, NULL as income_type, categories.name as label, expenses.description, expenses.amount, 0 as order_count");

        return DB::query()->fromSub($inc->unionAll($exp), 't')->select('t.*');
    }

    public function recent(int $n = 8)
    {
        return $this->transactionsQuery()->orderByDesc('transaction_date')->orderByDesc('id')->limit($n)->get();
    }
}
