@extends('layouts.app')
@section('title', 'Target Keuangan')

@section('content')
<div class="stagger mx-auto max-w-3xl space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Target Keuangan</h1>
        <p class="text-sm text-neutral-400">Tetapkan target laba bersih bulanan. Menyimpan ulang bulan yang sama akan memperbarui nominalnya.</p>
    </div>

    <form method="POST" action="{{ route('targets.store') }}" class="card grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        <div>
            <label class="label">Bulan</label>
            <input type="month" name="month" class="input" value="{{ old('month', $currentMonth) }}">
            @error('month')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div x-data="money(@js(old('target_amount')))">
            <label class="label">Target laba bersih (Rp)</label>
            <input type="text" inputmode="numeric" x-model="shown" placeholder="0" class="input" autocomplete="off">
            <input type="hidden" name="target_amount" :value="raw">
            @error('target_amount')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <button class="btn-primary" :disabled="busy">Simpan</button>
    </form>

    <div class="space-y-3">
        @forelse ($targets as $t)
            @php
                $p = $t['percent'] ?? 0;
                $payload = ['action' => route('targets.destroy', $t['id']), 'label' => 'Target '.$t['month']->translatedFormat('F Y')];
            @endphp
            <section class="card" x-data="{ w: 0 }" x-init="setTimeout(() => w = {{ min(max($p, 0), 100) }}, 200)">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold">{{ $t['month']->translatedFormat('F Y') }}</h2>
                        <p class="text-xs text-neutral-500">Laba @rp($t['actual']) dari @rp($t['target'])</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-extrabold {{ $p >= 100 ? 'text-gain' : '' }}">{{ $t['percent'] }}%</span>
                        <button type="button" class="icon-btn hover:!text-loss" @click="$dispatch('confirm-delete', @js($payload))"><x-icon name="trash" class="size-4" /></button>
                    </div>
                </div>
                <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-white/5">
                    <div class="h-full rounded-full bg-gradient-to-r from-brand to-[#ff4d8d] transition-[width] duration-1000 ease-smooth" :style="`width:${w}%`"></div>
                </div>
            </section>
        @empty
            <div class="card py-12 text-center text-sm text-neutral-500">Belum ada target.</div>
        @endforelse
    </div>
</div>
@endsection
