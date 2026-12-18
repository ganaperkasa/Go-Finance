<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use App\Models\WorkSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function create()
    {
        return view('expenses.form', $this->formData(new Expense));
    }

    public function store(Request $request)
    {
        Expense::create($this->validated($request));

        return redirect()->route('transactions.index')->with('status', 'Pengeluaran tersimpan.');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.form', $this->formData($expense));
    }

    public function update(Request $request, Expense $expense)
    {
        $expense->update($this->validated($request));

        return redirect()->route('transactions.index')->with('status', 'Pengeluaran diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('transactions.index')->with('status', 'Pengeluaran dihapus.');
    }

    private function formData(Expense $expense): array
    {
        return [
            'expense' => $expense,
            'sessions' => WorkSession::choices(),
            'categories' => Category::expense()
                ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $expense->category_id))
                ->orderBy('id')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'transaction_date' => ['required', 'date'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'EXPENSE')],
            'amount' => ['required', 'integer', 'min:1', 'max:99999999999'],
            'description' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'work_session_id' => ['nullable', 'exists:work_sessions,id'],
        ]);
    }
}
