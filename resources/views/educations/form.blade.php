<form action="{{ $action }}" method="POST" class="mt-6 space-y-4 rounded-xl border border-slate-200 bg-white p-6">
    @csrf
    @method($method)
    <div>
        <label for="period" class="text-sm font-medium">Periode</label>
        <input id="period" name="period" value="{{ old('period', $education?->period) }}" class="mt-1 w-full rounded-lg border-slate-300">
        @error('period')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="title" class="text-sm font-medium">Institusi / program</label>
        <input id="title" name="title" value="{{ old('title', $education?->title) }}" required class="mt-1 w-full rounded-lg border-slate-300">
        @error('title')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="description" class="text-sm font-medium">Deskripsi</label>
        <textarea id="description" name="description" rows="4" required class="mt-1 w-full rounded-lg border-slate-300">{{ old('description', $education?->description) }}</textarea>
        @error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="sort_order" class="text-sm font-medium">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $education?->sort_order ?? 0) }}" required class="mt-1 w-full rounded-lg border-slate-300">
        @error('sort_order')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white">Simpan</button>
</form>
