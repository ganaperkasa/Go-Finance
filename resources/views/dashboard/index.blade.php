@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php $pct = $target['percent']; @endphp
<div class="stagger space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-neutral-300">{{ $from->translatedFormat('d M') }} – {{ $to->translatedFormat('d M Y') }}</p>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Ringkasan Keuangan</h1>
        </div>
        @include('partials.period-filter')
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_330px]">
        <div class="space-y-5">
            {{-- Hero: laba bersih --}}
            <section class="card bg-gradient-to-br from-[#1b1b1b] to-[#111]">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-neutral-400">Laba bersih</p>
                        <p class="mt-1 text-4xl font-extrabold tracking-tight sm:text-5xl" x-data="countUp({{ $summary['profit'] }}, { prefix: 'Rp ' })" x-text="shown">@rp($summary['profit'])</p>
                        @if ($pct !== null)
                            <span class="mt-3 inline-block rounded-full bg-gain/15 px-2.5 py-1 text-xs font-bold text-gain">{{ $pct }}% dari target</span>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('expenses.create') }}" class="btn-ghost !border-brand/40 !text-brand-soft">+ Pengeluaran</a>
                        <a href="{{ route('incomes.create') }}" class="btn-primary">+ Pendapatan</a>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-white/[.04] p-4 transition duration-300 ease-smooth hover:-translate-y-0.5 hover:bg-white/[.07]">
                        <div class="flex items-center gap-2 text-xs text-neutral-400"><x-icon name="up" class="size-4 text-gain" />Pendapatan</div>
                        <p class="mt-2 text-lg font-bold" x-data="countUp({{ $summary['income'] }}, { prefix: 'Rp ' })" x-text="shown">@rp($summary['income'])</p>
                    </div>
                    <div class="rounded-2xl bg-white/[.04] p-4 transition duration-300 ease-smooth hover:-translate-y-0.5 hover:bg-white/[.07]">
                        <div class="flex items-center gap-2 text-xs text-neutral-400"><x-icon name="down" class="size-4 text-loss" />Pengeluaran</div>
                        <p class="mt-2 text-lg font-bold" x-data="countUp({{ $summary['expense'] }}, { prefix: 'Rp ' })" x-text="shown">@rp($summary['expense'])</p>
                    </div>
                    <div class="rounded-2xl bg-white/[.04] p-4 transition duration-300 ease-smooth hover:-translate-y-0.5 hover:bg-white/[.07]">
                        <div class="flex items-center gap-2 text-xs text-neutral-400"><x-icon name="receipt" class="size-4 text-brand-soft" />Jumlah order</div>
                        <p class="mt-2 text-lg font-bold" x-data="countUp({{ $summary['orders'] }})" x-text="shown">{{ $summary['orders'] }}</p>
                    </div>
                </div>
            </section>

            {{-- Grafik --}}
            <section class="card" x-data="moneyChart(@js($chart['labels']), @js($chart['income']), @js($chart['expense']))">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-bold">Pendapatan vs Pengeluaran</h2>
                    <div class="flex items-center gap-4 text-xs text-neutral-400">
                        <span class="flex items-center gap-1.5"><i class="size-2 rounded-full bg-brand"></i>Pendapatan</span>
                        <span class="flex items-center gap-1.5"><i class="size-2 rounded-full bg-[#ff5c93]"></i>Pengeluaran</span>
                    </div>
                </div>
                <div class="h-72"><canvas x-ref="canvas"></canvas></div>
            </section>
        </div>

        <div class="space-y-5">
            <section class="card">
                <p class="text-sm text-neutral-400">Rata-rata per order</p>
                <p class="mt-1 text-3xl font-extrabold">@if ($summary['avg'] !== null)@rp($summary['avg'])@else - @endif</p>
                <p class="mt-1 text-xs text-neutral-500">Bonus dan rekap tanpa jumlah order tidak dihitung.</p>
            </section>

            {{-- Gauge target --}}
            <section class="card text-center">
                <h2 class="text-left font-bold">Target {{ $target['month']->translatedFormat('F Y') }}</h2>
                <div x-data="{ p: 0 }" x-init="setTimeout(() => p = {{ min(max($pct ?? 0, 0), 100) }}, 250)" class="relative mx-auto mt-2 w-52">
                    <svg viewBox="0 0 180 180" class="w-full">
                        <defs><linearGradient id="gauge" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ff5f1f" /><stop offset="1" stop-color="#ff4d8d" /></linearGradient></defs>
                        <circle cx="90" cy="90" r="70" fill="none" stroke="#2a2a2a" stroke-width="12" stroke-linecap="round" stroke-dasharray="293.2 439.8" transform="rotate(150 90 90)" />
                        <circle cx="90" cy="90" r="70" fill="none" stroke="url(#gauge)" stroke-width="12" stroke-linecap="round" :stroke-opacity="p > 0 ? 1 : 0" :stroke-dasharray="`${p / 100 * 293.2} 439.8`" transform="rotate(150 90 90)" style="transition: stroke-dasharray 1.4s cubic-bezier(.22,1,.36,1)" />
                    </svg>
                    <div class="absolute inset-0 grid place-content-center pb-3">
                        @if ($pct !== null)
                            <p class="text-4xl font-extrabold" x-data="countUp({{ $pct }})" x-text="shown + '%'">{{ round($pct) }}%</p>
                            <p class="text-xs text-neutral-500">tercapai</p>
                        @else
                            <p class="text-sm text-neutral-500">Belum diatur</p>
                        @endif
                    </div>
                </div>
                @if ($target['target'] > 0)
                    <p class="text-xs text-neutral-500">Laba @rp($target['actual']) dari @rp($target['target'])</p>
                @else
                    <a href="{{ route('targets.index') }}" class="btn-ghost mt-3 !py-2 text-xs">Atur target bulan ini</a>
                @endif
            </section>
        </div>
    </div>

    {{-- Transaksi terbaru --}}
    <section class="card !p-3 sm:!p-4">
        <div class="mb-2 flex items-center justify-between px-3 pt-2">
            <h2 class="font-bold">Transaksi terbaru</h2>
            <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-brand-soft hover:underline">Lihat semua</a>
        </div>
        @forelse ($recent as $r)
            @include('partials.transaction-row')
        @empty
            <div class="py-10 text-center">
                <p class="text-sm text-neutral-500">Belum ada transaksi.</p>
                <a href="{{ route('incomes.create') }}" class="btn-primary mt-4">Catat pendapatan pertama</a>
            </div>
        @endforelse
    </section>
</div>
@endsection
