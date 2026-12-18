@extends('layouts.app')
@section('title', 'Ubah Sesi Kerja')

@section('content')
<div class="stagger mx-auto max-w-2xl space-y-5">
    <h1 class="text-2xl font-extrabold tracking-tight">Ubah Sesi Kerja</h1>
    <form method="POST" action="{{ route('sessions.update', $s) }}" class="card space-y-4" x-data="{ busy: false }" @submit="busy = true">
        @csrf @method('PUT')
        @include('sessions._fields')
        <div class="flex gap-3">
            <button class="btn-primary flex-1" :disabled="busy">Simpan</button>
            <a href="{{ route('sessions.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
