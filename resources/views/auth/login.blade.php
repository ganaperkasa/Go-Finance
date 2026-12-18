<!DOCTYPE html>
<html lang="id" class="{{ $reduceMotion ? 'no-motion' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · {{ $appName }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative grid min-h-screen place-items-center px-4">
    <div class="hero-glow"></div>
    <form method="POST" action="{{ route('login') }}" class="modal-pop card relative z-10 w-full max-w-sm space-y-5 !p-8" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        <div class="text-center">
            <div class="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-brand/15 text-brand"><x-icon name="logo" class="size-7" /></div>
            <h1 class="text-2xl font-extrabold">{{ $appName }}</h1>
            <p class="text-sm text-neutral-500">Masuk untuk melihat keuanganmu</p>
        </div>
        <div>
            <label class="label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="input" autofocus required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label">Kata sandi</label>
            <input type="password" name="password" class="input" required>
        </div>
        <label class="flex items-center gap-2 text-sm text-neutral-400"><input type="checkbox" name="remember" class="accent-[#ff5f1f]">Ingat saya</label>
        <button class="btn-primary w-full" :disabled="busy">Masuk</button>
    </form>
</body>
</html>
