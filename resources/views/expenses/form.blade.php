@extends('layouts.app')
@section('title', $expense->exists ? 'Ubah Pengeluaran' : 'Tambah Pengeluaran')

@section('content')
<div class="stagger mx-auto max-w-2xl space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight">{{ $expense->exists ? 'Ubah' : 'Tambah' }} Pengeluaran</h1>
        <p class="text-sm text-neutral-400">Semua pengeluaran aktif mengurangi laba bersih.</p>
    </div>

    <form method="POST" action="{{ $expense->exists ? route('expenses.update', $expense) : route('expenses.store') }}" class="card space-y-5" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        @if ($expense->exists) @method('PUT') @endif

        <div>
            <label class="label">Tanggal</label>
            <input type="date" name="transaction_date" class="input" value="{{ old('transaction_date', $expense->transaction_date?->format('Y-m-d') ?? now()->toDateString()) }}">
            @error('transaction_date')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label">Kategori</label>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                @foreach ($categories as $c)
                    <label>
                        <input type="radio" name="category_id" value="{{ $c->id }}" class="peer sr-only" @checked(old('category_id', $expense->category_id) == $c->id)>
                        <span class="pill">{{ $c->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div x-data="money(@js(old('amount', $expense->amount)))">
            <label class="label">Nominal (Rp)</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-neutral-500">Rp</span>
                <input type="text" inputmode="numeric" x-model="shown" placeholder="0" autocomplete="off" class="input !pl-11 text-lg font-bold">
                <input type="hidden" name="amount" :value="raw">
            </div>
            @error('amount')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label">Keterangan</label>
            <input type="text" name="description" class="input" maxlength="255" value="{{ old('description', $expense->description) }}" placeholder="Opsional">
        </div>

        <div>
            <label class="label">Sesi kerja (opsional)</label>
            <select name="work_session_id" class="input">
                <option value="">Tanpa sesi</option>
                @foreach ($sessions as $s)
                    <option value="{{ $s->id }}" @selected(old('work_session_id', $expense->work_session_id) == $s->id)>{{ $s->session_date->translatedFormat('d M Y') }}@if ($s->start_time) · {{ substr($s->start_time, 0, 5) }}@endif</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label">Catatan</label>
            <textarea name="notes" rows="2" class="input" maxlength="1000">{{ old('notes', $expense->notes) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="btn-primary flex-1" :disabled="busy">Simpan</button>
            <a href="{{ route('transactions.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
