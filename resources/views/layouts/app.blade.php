<!DOCTYPE html>
<html lang="id" class="{{ $reduceMotion ? 'no-motion' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0b0b">
    <title>@yield('title', 'Dashboard') · {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $nav = [
        ['dashboard', 'dashboard', 'Dashboard', ['dashboard']],
        ['transactions.index', 'list', 'Transaksi', ['transactions.*', 'incomes.*', 'expenses.*']],
        ['reports.index', 'chart', 'Laporan', ['reports.*']],
        ['targets.index', 'target', 'Target Keuangan', ['targets.*']],
        ['sessions.index', 'clock', 'Sesi Kerja', ['sessions.*']],
        ['settings.index', 'settings', 'Pengaturan', ['settings.*']],
    ];
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1));
@endphp
<body class="relative min-h-screen" x-data="confirmDelete()" @confirm-delete.window="ask($event.detail)" @keydown.escape.window="open = false">
    <div class="hero-glow"></div>

    {{-- Sidebar desktop --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-[88px] flex-col items-center border-r border-white/5 bg-black py-6 lg:flex">
        <a href="{{ route('dashboard') }}" class="mb-8 grid size-11 place-items-center rounded-2xl bg-brand/15 text-brand transition duration-300 ease-smooth hover:rotate-6 hover:scale-110">
            <x-icon name="logo" class="size-6" />
        </a>
        <nav class="flex flex-1 flex-col items-center gap-2">
            @foreach ($nav as [$route, $icon, $label, $patterns])
                @php $active = request()->routeIs(...$patterns); @endphp
                <a href="{{ route($route) }}" class="group relative grid size-11 place-items-center rounded-2xl transition duration-300 ease-smooth {{ $active ? 'bg-white/10 text-white' : 'text-neutral-500 hover:bg-white/5 hover:text-white' }}">
                    <x-icon :name="$icon" />
                    @if ($active)<span class="absolute -left-[22px] h-6 w-1 rounded-r bg-brand"></span>@endif
                    <span class="pointer-events-none absolute left-14 z-40 translate-x-1 whitespace-nowrap rounded-lg bg-neutral-800 px-2.5 py-1 text-xs opacity-0 transition duration-200 group-hover:translate-x-0 group-hover:opacity-100">{{ $label }}</span>
                </a>
            @endforeach
        </nav>
        <div class="relative" x-data="{ o: false }" @click.outside="o = false">
            <button @click="o = !o" :class="o && 'rotate-45 !bg-brand !text-white'" class="grid size-12 place-items-center rounded-full border border-white/10 bg-white/5 text-neutral-300 transition duration-300 ease-smooth hover:bg-white/10">
                <x-icon name="plus" />
            </button>
            <div x-show="o" x-cloak x-transition.origin.bottom.left class="absolute bottom-0 left-16 w-48 space-y-1 rounded-2xl border border-white/10 bg-neutral-900 p-2 shadow-2xl">
                <a href="{{ route('incomes.create') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-white/5"><x-icon name="up" class="size-4 text-gain" />Pendapatan</a>
                <a href="{{ route('expenses.create') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-white/5"><x-icon name="down" class="size-4 text-loss" />Pengeluaran</a>
            </div>
        </div>
    </aside>

    <div class="relative z-10 lg:pl-[88px]">
        <header class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 pt-5 lg:px-8">
            <div class="flex items-center gap-2 rounded-full bg-black/40 px-4 py-2 text-xs font-medium backdrop-blur">
                <x-icon name="calendar" class="size-4 text-brand-soft" />{{ now()->translatedFormat('l, d M Y') }}
            </div>
            <div class="relative flex items-center gap-3" x-data="{ o: false }" @click.outside="o = false">
                <span class="hidden text-sm font-semibold sm:block">{{ $appName }}</span>
                <button @click="o = !o" class="grid size-10 place-items-center rounded-full bg-black/50 text-sm font-bold ring-1 ring-white/15 transition duration-300 ease-smooth hover:scale-105 hover:ring-brand">{{ $initial }}</button>
                <div x-show="o" x-cloak x-transition.origin.top.right class="absolute right-0 top-12 w-56 rounded-2xl border border-white/10 bg-neutral-900 p-2 shadow-2xl">
                    <div class="px-3 py-2"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="truncate text-xs text-neutral-500">{{ auth()->user()->email }}</p></div>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm text-loss hover:bg-white/5"><x-icon name="logout" class="size-4" />Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 pb-32 pt-6 lg:px-8 lg:pb-12">
            @yield('content')
        </main>
    </div>

    {{-- Navigasi bawah (ponsel) --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 lg:hidden" x-data="{ sheet: null }" @keydown.escape.window="sheet = null">
        <div x-show="sheet" x-cloak x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="sheet = null"></div>

        <div x-show="sheet === 'add'" x-cloak x-transition.origin.bottom class="relative mx-4 mb-3 grid grid-cols-2 gap-3 rounded-3xl border border-white/10 bg-panel p-4">
            <a href="{{ route('incomes.create') }}" class="flex flex-col items-center gap-2 rounded-2xl bg-gain/10 py-5 text-sm font-semibold text-gain"><x-icon name="up" />Pendapatan</a>
            <a href="{{ route('expenses.create') }}" class="flex flex-col items-center gap-2 rounded-2xl bg-loss/10 py-5 text-sm font-semibold text-loss"><x-icon name="down" />Pengeluaran</a>
        </div>

        <div x-show="sheet === 'more'" x-cloak x-transition.origin.bottom class="relative mx-4 mb-3 space-y-1 rounded-3xl border border-white/10 bg-panel p-3">
            <a href="{{ route('targets.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm hover:bg-white/5"><x-icon name="target" class="size-5 text-brand-soft" />Target Keuangan</a>
            <a href="{{ route('sessions.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm hover:bg-white/5"><x-icon name="clock" class="size-5 text-brand-soft" />Sesi Kerja</a>
            <a href="{{ route('settings.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm hover:bg-white/5"><x-icon name="settings" class="size-5 text-brand-soft" />Pengaturan</a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm text-loss hover:bg-white/5"><x-icon name="logout" class="size-5" />Keluar</button>
            </form>
        </div>

        <div class="relative mx-3 mb-3 flex items-center justify-around rounded-3xl border border-white/10 bg-black/80 px-2 py-2 backdrop-blur-xl">
            @php
                $mobile = [['dashboard', 'dashboard', ['dashboard']], ['transactions.index', 'list', ['transactions.*', 'incomes.*', 'expenses.*']]];
                $mobile2 = [['reports.index', 'chart', ['reports.*']]];
            @endphp
            @foreach ($mobile as [$r, $i, $p])
                <a href="{{ route($r) }}" class="grid size-12 place-items-center rounded-2xl transition duration-300 {{ request()->routeIs(...$p) ? 'bg-white/10 text-brand' : 'text-neutral-500' }}"><x-icon :name="$i" /></a>
            @endforeach
            <button @click="sheet = sheet === 'add' ? null : 'add'" :class="sheet === 'add' && 'rotate-45'" class="-mt-6 grid size-14 place-items-center rounded-full bg-brand text-white shadow-[0_10px_30px_-8px_rgba(255,95,31,.9)] transition duration-300 ease-smooth active:scale-90"><x-icon name="plus" class="size-6" /></button>
            @foreach ($mobile2 as [$r, $i, $p])
                <a href="{{ route($r) }}" class="grid size-12 place-items-center rounded-2xl transition duration-300 {{ request()->routeIs(...$p) ? 'bg-white/10 text-brand' : 'text-neutral-500' }}"><x-icon :name="$i" /></a>
            @endforeach
            <button @click="sheet = sheet === 'more' ? null : 'more'" class="grid size-12 place-items-center rounded-2xl text-neutral-500"><x-icon name="menu" /></button>
        </div>
    </nav>

    {{-- Toast --}}
    @if (session('status'))
        <div x-data="{ s: true }" x-init="setTimeout(() => s = false, 3500)" x-show="s" x-transition.duration.400ms class="fixed right-4 top-4 z-50 flex items-center gap-2 rounded-2xl border border-gain/30 bg-neutral-900/90 px-4 py-3 text-sm shadow-2xl backdrop-blur">
            <x-icon name="check" class="size-4 text-gain" />{{ session('status') }}
        </div>
    @endif

    {{-- Modal hapus --}}
    <div x-show="open" x-cloak x-transition.opacity.duration.250ms class="fixed inset-0 z-50 grid place-items-center p-4">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="open = false"></div>
        <form method="POST" :action="action" class="modal-pop relative w-full max-w-sm rounded-3xl border border-white/10 bg-panel p-6 text-center">
            @csrf @method('DELETE')
            <div class="mx-auto mb-4 grid size-12 place-items-center rounded-2xl bg-loss/15 text-loss"><x-icon name="trash" /></div>
            <h3 class="font-bold">Hapus data ini?</h3>
            <p class="mt-1 text-sm text-neutral-400" x-text="label"></p>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" class="btn-ghost" @click="open = false">Batal</button>
                <button class="btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</body>
</html>
