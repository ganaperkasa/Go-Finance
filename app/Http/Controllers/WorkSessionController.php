<?php

namespace App\Http\Controllers;

use App\Models\WorkSession;
use Illuminate\Http\Request;

class WorkSessionController extends Controller
{
    public function index()
    {
        $sessions = WorkSession::withSum('incomes', 'amount')->withSum('expenses', 'amount')
            ->orderByDesc('session_date')->orderByDesc('id')->simplePaginate(10);

        return view('sessions.index', ['sessions' => $sessions]);
    }

    public function store(Request $r)
    {
        WorkSession::create($this->validated($r));

        return redirect()->route('sessions.index')->with('status', 'Sesi kerja tersimpan.');
    }

    public function edit(WorkSession $workSession)
    {
        return view('sessions.edit', ['s' => $workSession]);
    }

    public function update(Request $r, WorkSession $workSession)
    {
        $workSession->update($this->validated($r));

        return redirect()->route('sessions.index')->with('status', 'Sesi kerja diperbarui.');
    }

    public function destroy(WorkSession $workSession)
    {
        $workSession->delete(); // transaksi tetap ada (FK null on delete)

        return redirect()->route('sessions.index')->with('status', 'Sesi kerja dihapus.');
    }

    private function validated(Request $r): array
    {
        $d = $r->validate([
            'session_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $d['status'] = ! empty($d['end_time']) ? 'DONE' : 'OPEN';

        return $d;
    }
}
