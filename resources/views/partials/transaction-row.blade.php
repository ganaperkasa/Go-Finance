@php
    $isIncome = $r->kind === 'income';
    $typeLabel = $isIncome ? (\App\Models\Income::TYPES[$r->income_type] ?? '') : 'Pengeluaran';
    $payload = [
        'action' => route($isIncome ? 'incomes.destroy' : 'expenses.destroy', $r->id),
        'label' => $r->label.' · Rp '.number_format($r->amount, 0, ',', '.'),
    ];
@endphp
<div class="group flex items-center gap-3 rounded-2xl px-3 py-3 transition duration-300 hover:bg-white/[.03]">
    <div class="grid size-11 shrink-0 place-items-center rounded-2xl {{ $isIncome ? 'bg-gain/10 text-gain' : 'bg-loss/10 text-loss' }}">
        <x-icon :name="$isIncome ? 'up' : 'down'" />
    </div>
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-semibold">{{ $r->label }} <span class="ml-1 text-xs font-normal text-neutral-500">{{ $typeLabel }}</span></p>
        <p class="truncate text-xs text-neutral-500">{{ \Carbon\Carbon::parse($r->transaction_date)->translatedFormat('d M Y') }}@if ($r->description) · {{ $r->description }}@endif</p>
    </div>
    <p class="text-sm font-bold {{ $isIncome ? 'text-gain' : 'text-loss' }}">{{ $isIncome ? '+' : '−' }}@rp($r->amount)</p>
    <div class="flex gap-1 transition lg:opacity-0 lg:group-hover:opacity-100">
        <a href="{{ route($isIncome ? 'incomes.edit' : 'expenses.edit', $r->id) }}" class="icon-btn"><x-icon name="pencil" class="size-4" /></a>
        <button type="button" class="icon-btn hover:!text-loss" @click="$dispatch('confirm-delete', @js($payload))"><x-icon name="trash" class="size-4" /></button>
    </div>
</div>
