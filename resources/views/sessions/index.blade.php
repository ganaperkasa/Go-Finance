@extends('layouts.app')
@section('title', 'Sesi Kerja')

@section('content')
<div class="stagger mx-auto max-w-3xl space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Sesi Kerja</h1>
        <p class="text-sm text-neutral-400">Opsional. Transaksi tetap bisa disimpan tanpa sesi.</p>
    </div>

    <form method="POST" action="{{ route('sessions.store') }}" class="card space-y-4" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        @include('sessions._fields', ['s' => new \App\Models\WorkSession])
        <button class="btn-primary" :disabled="busy">Tambah sesi</button>
    </form>

    <div class="space-y-3">
        @forelse ($sessions as $s)
            @php $payload = ['action' => route('sessions.destroy', $s), 'label' => 'Sesi '.$s->session_date->translatedFormat('d M Y')]; @endphp
            <section class="card flex flex-wrap items-center justify-between gap-3 !p-4">
                <div>
                    <p class="font-semibold">{{ $s->session_date->translatedFormat('l, d M Y') }}
                        <span class="ml-2 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $s->status === 'DONE' ? 'bg-gain/15 text-gain' : 'bg-brand/15 text-brand-soft' }}">{{ $s->status === 'DONE' ? 'Selesai' : 'Berjalan' }}</span>
                    </p>
                    <p class="text-xs text-neutral-500">
                        {{ $s->start_time ? substr($s->start_time, 0, 5) : '--:--' }} – {{ $s->end_time ? substr($s->end_time, 0, 5) : '--:--' }}
                        @if ($s->notes) · {{ \Illuminate\Support\Str::limit($s->notes, 50) }}@endif
                    </p>
                </div>
                <div class="flex items-center gap-4 text-right text-xs">
                    <div><p class="text-neutral-500">Pendapatan</p><p class="font-bold text-gain">@rp($s->incomes_sum_amount ?? 0)</p></div>
                    <div><p class="text-neutral-500">Pengeluaran</p><p class="font-bold text-loss">@rp($s->expenses_sum_amount ?? 0)</p></div>
                    <div class="flex">
                        <a href="{{ route('sessions.edit', $s) }}" class="icon-btn"><x-icon name="pencil" class="size-4" /></a>
                        <button type="button" class="icon-btn hover:!text-loss" @click="$dispatch('confirm-delete', @js($payload))"><x-icon name="trash" class="size-4" /></button>
                    </div>
                </div>
            </section>
        @empty
            <div class="card py-12 text-center text-sm text-neutral-500">Belum ada sesi kerja.</div>
        @endforelse

        @if ($sessions->hasPages())
            <div class="flex justify-between">
                @if ($sessions->previousPageUrl())<a href="{{ $sessions->previousPageUrl() }}" class="btn-ghost !py-2">← Sebelumnya</a>@else<span></span>@endif
                @if ($sessions->nextPageUrl())<a href="{{ $sessions->nextPageUrl() }}" class="btn-ghost !py-2">Berikutnya →</a>@endif
            </div>
        @endif
    </div>
</div>
@endsection
