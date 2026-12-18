@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<div class="stagger space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-neutral-300">{{ $from->translatedFormat('d M') }} – {{ $to->translatedFormat('d M Y') }}</p>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Riwayat Transaksi</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('expenses.create') }}" class="btn-ghost">+ Pengeluaran</a>
            <a href="{{ route('incomes.create') }}" class="btn-primary">+ Pendapatan</a>
        </div>
    </div>

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex gap-1 rounded-2xl bg-white/[.04] p-1.5">
            @foreach ([null => 'Semua', 'income' => 'Pendapatan', 'expense' => 'Pengeluaran'] as $k => $l)
                <a href="{{ request()->fullUrlWithQuery(['type' => $k, 'page' => null]) }}" class="pill-tab {{ $kind === $k ? 'is-active' : '' }}">{{ $l }}</a>
            @endforeach
        </div>
        @include('partials.period-filter')
    </div>

    <div class="grid grid-cols-3 gap-3">
        <div class="card !p-4"><p class="text-xs text-neutral-500">Pendapatan</p><p class="mt-1 text-sm font-bold text-gain sm:text-lg">@rp($summary['income'])</p></div>
        <div class="card !p-4"><p class="text-xs text-neutral-500">Pengeluaran</p><p class="mt-1 text-sm font-bold text-loss sm:text-lg">@rp($summary['expense'])</p></div>
        <div class="card !p-4"><p class="text-xs text-neutral-500">Laba bersih</p><p class="mt-1 text-sm font-bold sm:text-lg">@rp($summary['profit'])</p></div>
    </div>

    <section class="card !p-2 sm:!p-3">
        @forelse ($rows as $r)
            @include('partials.transaction-row')
        @empty
            <p class="py-12 text-center text-sm text-neutral-500">Tidak ada transaksi pada periode ini.</p>
        @endforelse

        @if ($rows->hasPages())
            <div class="mt-2 flex items-center justify-between border-t border-white/5 px-3 pt-3">
                @if ($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}" class="btn-ghost !py-2">← Sebelumnya</a>@else<span></span>@endif
                @if ($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}" class="btn-ghost !py-2">Berikutnya →</a>@endif
            </div>
        @endif
    </section>
</div>
@endsection
