@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="stagger space-y-5">
    <div>
        <p class="text-sm text-neutral-300">{{ $label }}</p>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Laporan</h1>
    </div>

    <form method="GET" class="card flex flex-wrap items-end gap-4" x-data="{ mode: @js($mode) }">
        <div>
            <label class="label">Jenis laporan</label>
            <div class="flex gap-1 rounded-2xl bg-white/[.04] p-1.5">
                @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'custom' => 'Kustom'] as $v => $l)
                    <label>
                        <input type="radio" name="mode" value="{{ $v }}" x-model="mode" class="peer sr-only">
                        <span class="pill-tab block peer-checked:bg-brand peer-checked:text-white">{{ $l }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div x-show="mode !== 'custom'" x-cloak x-transition>
            <label class="label">Tanggal acuan</label>
            <input type="date" name="date" value="{{ $date->toDateString() }}" class="input">
        </div>
        <div x-show="mode === 'custom'" x-cloak x-transition class="flex items-end gap-2">
            <div><label class="label">Dari</label><input type="date" name="from" value="{{ $from->toDateString() }}" class="input"></div>
            <div><label class="label">Sampai</label><input type="date" name="to" value="{{ $to->toDateString() }}" class="input"></div>
        </div>
        <button class="btn-primary">Tampilkan</button>
    </form>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="card !p-4"><p class="text-xs text-neutral-500">Pendapatan</p><p class="mt-1 text-lg font-bold text-gain" x-data="countUp({{ $summary['income'] }}, { prefix: 'Rp ' })" x-text="shown">@rp($summary['income'])</p></div>
        <div class="card !p-4"><p class="text-xs text-neutral-500">Pengeluaran</p><p class="mt-1 text-lg font-bold text-loss" x-data="countUp({{ $summary['expense'] }}, { prefix: 'Rp ' })" x-text="shown">@rp($summary['expense'])</p></div>
        <div class="card !p-4"><p class="text-xs text-neutral-500">Laba bersih</p><p class="mt-1 text-lg font-bold" x-data="countUp({{ $summary['profit'] }}, { prefix: 'Rp ' })" x-text="shown">@rp($summary['profit'])</p></div>
        <div class="card !p-4"><p class="text-xs text-neutral-500">Order · rata-rata</p><p class="mt-1 text-lg font-bold">{{ $summary['orders'] }} · @if ($summary['avg'] !== null)@rp($summary['avg'])@else - @endif</p></div>
    </div>

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="card">
            <h2 class="mb-3 font-bold">Per layanan</h2>
            <table class="w-full text-sm">
                <tbody>
                @forelse ($breakdown['services'] as $row)
                    <tr class="border-t border-white/5 first:border-0"><td class="py-2.5">{{ $row->name }}</td><td class="text-right text-xs text-neutral-500">{{ $row->orders }} order</td><td class="w-32 text-right font-semibold text-gain">@rp($row->total)</td></tr>
                @empty
                    <tr><td class="py-6 text-center text-neutral-500">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
        <section class="card">
            <h2 class="mb-3 font-bold">Per kategori pengeluaran</h2>
            <table class="w-full text-sm">
                <tbody>
                @forelse ($breakdown['categories'] as $row)
                    <tr class="border-t border-white/5 first:border-0"><td class="py-2.5">{{ $row->name }}</td><td class="w-32 text-right font-semibold text-loss">@rp($row->total)</td></tr>
                @empty
                    <tr><td class="py-6 text-center text-neutral-500">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section class="card overflow-x-auto">
        <h2 class="mb-3 font-bold">Rincian harian</h2>
        <table class="w-full min-w-[480px] text-sm">
            <thead><tr class="text-left text-xs text-neutral-500"><th class="pb-2 font-medium">Tanggal</th><th class="pb-2 text-right font-medium">Pendapatan</th><th class="pb-2 text-right font-medium">Pengeluaran</th><th class="pb-2 text-right font-medium">Laba</th></tr></thead>
            <tbody>
            @php $any = false; @endphp
            @foreach ($daily['dates'] as $i => $d)
                @if ($daily['income'][$i] || $daily['expense'][$i])
                    @php $any = true; @endphp
                    <tr class="border-t border-white/5">
                        <td class="py-2.5">{{ \Carbon\Carbon::parse($d)->translatedFormat('D, d M') }}</td>
                        <td class="text-right text-gain">@rp($daily['income'][$i])</td>
                        <td class="text-right text-loss">@rp($daily['expense'][$i])</td>
                        <td class="text-right font-semibold">@rp($daily['income'][$i] - $daily['expense'][$i])</td>
                    </tr>
                @endif
            @endforeach
            @unless ($any)<tr><td colspan="4" class="py-6 text-center text-neutral-500">Tidak ada transaksi pada periode ini.</td></tr>@endunless
            </tbody>
        </table>
    </section>
</div>
@endsection
