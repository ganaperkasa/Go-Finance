@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<div class="stagger mx-auto max-w-2xl space-y-5">
    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Pengaturan</h1>

    <form method="POST" action="{{ route('settings.update') }}" class="card space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="label">Nama aplikasi</label>
            <input type="text" name="app_name" class="input" maxlength="40" value="{{ old('app_name', $settings['app_name'] ?? 'GoFinance') }}">
            @error('app_name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label">Zona waktu</label>
            <input type="text" class="input opacity-60" value="Asia/Jakarta (WIB)" disabled>
        </div>
        <label class="flex items-center justify-between rounded-2xl bg-white/[.04] px-4 py-3">
            <span><span class="block text-sm font-semibold">Kurangi animasi</span><span class="text-xs text-neutral-500">Matikan transisi dan efek gerak.</span></span>
            <input type="checkbox" name="reduce_motion" value="1" class="size-5 accent-[#ff5f1f]" @checked(($settings['reduce_motion'] ?? '0') === '1')>
        </label>
        <button class="btn-primary">Simpan pengaturan</button>
    </form>

    <section class="card space-y-4">
        <h2 class="font-bold">Kategori pengeluaran</h2>
        <div class="space-y-1">
            @foreach ($categories as $c)
                <form method="POST" action="{{ route('settings.categories.toggle', $c) }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 hover:bg-white/[.03]">
                    @csrf @method('PATCH')
                    <span class="text-sm {{ $c->is_active ? '' : 'text-neutral-600 line-through' }}">{{ $c->name }}</span>
                    <button class="text-xs font-semibold {{ $c->is_active ? 'text-neutral-400 hover:text-loss' : 'text-brand-soft' }}">{{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
            @endforeach
        </div>
        <form method="POST" action="{{ route('settings.categories.store') }}" class="flex gap-2">
            @csrf
            <input type="text" name="name" class="input" placeholder="Kategori baru" maxlength="60">
            <button class="btn-primary shrink-0">Tambah</button>
        </form>
        @error('name')<p class="field-error">{{ $message }}</p>@enderror
    </section>
</div>
@endsection
