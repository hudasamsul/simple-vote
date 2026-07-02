<div class="mb-4">
    <label class="block mb-2">Judul</label>
    <input type="text" name="title" value="{{ old('title', $election->title ?? '') }}"
        class="w-full rounded border p-2">
    @error('title')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block mb-2">Deskripsi</label>
    <textarea name="description" class="w-full rounded border p-2">{{ old('description', $election->description ?? '') }}</textarea>
</div>

<div class="mb-4">
    <label class="block mb-2">Tanggal Mulai</label>
    <input type="date" name="start_date" value="{{ old('start_date', $election->start_date ?? '') }}"
        class="w-full rounded border p-2">
</div>

<div class="mb-4">
    <label class="block mb-2">Tanggal Selesai</label>
    <input type="date" name="end_date" value="{{ old('end_date', $election->end_date ?? '') }}"
        class="w-full rounded border p-2">
</div>

<button type="submit" style="background:red;color:white;padding:10px 20px;">
    Simpan
</button>
