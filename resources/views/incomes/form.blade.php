@extends('layouts.app')
@section('title', $income->exists ? 'Ubah Pendapatan' : 'Tambah Pendapatan')

@section('content')
<div class="stagger mx-auto max-w-2xl space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight">{{ $income->exists ? 'Ubah' : 'Tambah' }} Pendapatan</h1>
        <p class="text-sm text-neutral-400">Catat nominal bersih yang kamu terima setelah potongan aplikasi.</p>
    </div>

    <form method="POST" action="{{ $income->exists ? route('incomes.update', $income) : route('incomes.store') }}" class="card space-y-5"
          x-data="{ type: @js(old('income_type', $income->income_type ?? 'ORDER')), busy: false }" @submit="busy = true">
        @csrf
        @if ($income->exists) @method('PUT') @endif

        <div>
            <label class="label">Tanggal</label>
            <input type="date" name="transaction_date" class="input" value="{{ old('transaction_date', $income->transaction_date?->format('Y-m-d') ?? now()->toDateString()) }}">
            @error('transaction_date')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label">Metode pencatatan</label>
            <div class="grid grid-cols-3 gap-2">
                @foreach (\App\Models\Income::TYPES as $v => $l)
                    <label>
                        <input type="radio" name="income_type" value="{{ $v }}" x-model="type" class="peer sr-only">
                        <span class="pill">{{ $v === 'BONUS' ? 'Bonus' : $l }}</span>
                    </label>
                @endforeach
            </div>
            @error('income_type')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div x-show="type !== 'BONUS'" x-cloak x-transition>
            <label class="label">Layanan</label>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                @foreach (\App\Models\Income::SERVICES as $s)
                    <label>
                        <input type="radio" name="service_type" value="{{ $s }}" class="peer sr-only" @checked(old('service_type', $income->service_type ?? 'GoRide') === $s)>
                        <span class="pill">{{ $s }}</span>
                    </label>
                @endforeach
            </div>
            @error('service_type')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div x-data="money(@js(old('amount', $income->amount)))">
            <label class="label">Nominal bersih (Rp)</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-neutral-500">Rp</span>
                <input type="text" inputmode="numeric" x-model="shown" placeholder="0" autocomplete="off" class="input !pl-11 text-lg font-bold">
                <input type="hidden" name="amount" :value="raw">
            </div>
            @error('amount')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div x-show="type !== 'BONUS'" x-cloak x-transition>
            <label class="label">Jumlah order <span class="normal-case text-neutral-600" x-text="type === 'ORDER' ? '(minimal 1)' : '(opsional)'"></span></label>
            <input type="number" min="0" name="order_count" class="input" value="{{ old('order_count', $income->order_count ?: '') }}" placeholder="0">
            @error('order_count')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label">Keterangan</label>
            <input type="text" name="description" class="input" maxlength="255" value="{{ old('description', $income->description) }}" placeholder="Opsional">
        </div>

        <div>
            <label class="label">Sesi kerja (opsional)</label>
            <select name="work_session_id" class="input">
                <option value="">Tanpa sesi</option>
                @foreach ($sessions as $s)
                    <option value="{{ $s->id }}" @selected(old('work_session_id', $income->work_session_id) == $s->id)>{{ $s->session_date->translatedFormat('d M Y') }}@if ($s->start_time) · {{ substr($s->start_time, 0, 5) }}@endif</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label">Catatan</label>
            <textarea name="notes" rows="2" class="input" maxlength="1000">{{ old('notes', $income->notes) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="btn-primary flex-1" :disabled="busy">Simpan</button>
            <a href="{{ route('transactions.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
