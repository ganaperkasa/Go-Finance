<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\WorkSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class IncomeController extends Controller
{
    public function create()
    {
        return view('incomes.form', ['income' => new Income, 'sessions' => WorkSession::choices()]);
    }

    public function store(Request $request)
    {
        Income::create($this->validated($request));

        return redirect()->route('transactions.index')->with('status', 'Pendapatan tersimpan.');
    }

    public function edit(Income $income)
    {
        return view('incomes.form', ['income' => $income, 'sessions' => WorkSession::choices()]);
    }

    public function update(Request $request, Income $income)
    {
        $income->update($this->validated($request, $income));

        return redirect()->route('transactions.index')->with('status', 'Pendapatan diperbarui.');
    }

    public function destroy(Income $income)
    {
        $income->delete(); // soft delete: tidak ikut perhitungan

        return redirect()->route('transactions.index')->with('status', 'Pendapatan dihapus.');
    }

    private function validated(Request $request, ?Income $current = null): array
    {
        $type = $request->input('income_type');

        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'income_type' => ['required', Rule::in(array_keys(Income::TYPES))],
            'service_type' => $type === 'BONUS' ? ['nullable'] : ['required', Rule::in(Income::SERVICES)],
            'amount' => ['required', 'integer', 'min:1', 'max:99999999999'],
            'order_count' => $type === 'ORDER'
                ? ['required', 'integer', 'min:1', 'max:1000']
                : ['nullable', 'integer', 'min:0', 'max:1000'],
            'description' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'work_session_id' => ['nullable', 'exists:work_sessions,id'],
        ]);

        if ($data['income_type'] === 'BONUS') {
            $data['service_type'] = Income::BONUS;
            $data['order_count'] = 0; // bonus tidak menambah jumlah order
        }
        $data['order_count'] ??= 0;

        $this->guardConflict($data, $current);

        return $data;
    }

    /** Aturan bisnis #3 dan #4: per order dan rekap harian tidak boleh bercampur (divalidasi di backend). */
    private function guardConflict(array $data, ?Income $current): void
    {
        if ($data['income_type'] === 'BONUS') {
            return;
        }

        $clash = Income::whereDate('transaction_date', $data['transaction_date'])
            ->where('service_type', $data['service_type'])
            ->whereIn('income_type', $data['income_type'] === 'DAILY_SUMMARY' ? ['ORDER', 'DAILY_SUMMARY'] : ['DAILY_SUMMARY'])
            ->when($current, fn ($q) => $q->where('id', '!=', $current->id))
            ->first();

        if (! $clash) {
            return;
        }

        $msg = match (true) {
            $data['income_type'] === 'ORDER' => 'Tanggal dan layanan ini sudah memakai rekap harian. Ubah rekap tersebut atau pilih tanggal/layanan lain agar pendapatan tidak ganda.',
            $clash->income_type === 'ORDER' => 'Tanggal dan layanan ini sudah memiliki pencatatan per order. Dua metode tidak boleh dicampur agar pendapatan tidak ganda.',
            default => 'Rekap harian untuk tanggal dan layanan ini sudah ada. Ubah data yang sudah ada.',
        };

        throw ValidationException::withMessages(['income_type' => $msg]);
    }
}
