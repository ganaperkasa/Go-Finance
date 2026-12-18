@php $opts = \App\Services\FinancialReportService::PERIODS; @endphp
<div x-data="{ custom: {{ $period === 'custom' ? 'true' : 'false' }} }" class="flex flex-col items-start gap-3 sm:items-end">
    <div class="flex flex-wrap gap-1 rounded-2xl bg-white/[.04] p-1.5 backdrop-blur">
        @foreach ($opts as $key => $label)
            @if ($key === 'custom')
                <button type="button" @click="custom = !custom" class="pill-tab {{ $period === 'custom' ? 'is-active' : '' }}">{{ $label }}</button>
            @else
                <a href="{{ request()->fullUrlWithQuery(['period' => $key, 'from' => null, 'to' => null, 'page' => null]) }}" class="pill-tab {{ $period === $key ? 'is-active' : '' }}">{{ $label }}</a>
            @endif
        @endforeach
    </div>
    <form x-show="custom" x-cloak x-transition method="GET" class="flex flex-wrap items-center gap-2">
        <input type="hidden" name="period" value="custom">
        @foreach (request()->except('period', 'from', 'to', 'page') as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
        @endforeach
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="input !w-auto !py-2">
        <span class="text-neutral-500">–</span>
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="input !w-auto !py-2">
        <button class="btn-primary !py-2">Terapkan</button>
    </form>
</div>
