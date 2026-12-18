<div class="grid gap-4 sm:grid-cols-3">
    <div>
        <label class="label">Tanggal</label>
        <input type="date" name="session_date" class="input" value="{{ old('session_date', optional($s->session_date)->format('Y-m-d') ?? now()->toDateString()) }}">
        @error('session_date')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label">Mulai</label>
        <input type="time" name="start_time" class="input" value="{{ old('start_time', $s->start_time ? substr($s->start_time, 0, 5) : '') }}">
    </div>
    <div>
        <label class="label">Selesai</label>
        <input type="time" name="end_time" class="input" value="{{ old('end_time', $s->end_time ? substr($s->end_time, 0, 5) : '') }}">
    </div>
</div>
<div>
    <label class="label">Catatan</label>
    <textarea name="notes" rows="2" class="input" maxlength="1000">{{ old('notes', $s->notes) }}</textarea>
</div>
