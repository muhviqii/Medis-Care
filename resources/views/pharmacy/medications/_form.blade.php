<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="medication-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama obat <span class="text-rose-600">*</span></label>
        <input id="medication-name" type="text" name="name" value="{{ old('name', $medication->name ?? '') }}" required
               aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" class="w-full text-sm">
        @error('name') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="medication-category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
        <input id="medication-category" type="text" name="category" value="{{ old('category', $medication->category ?? '') }}" class="w-full text-sm">
        @error('category') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="medication-unit" class="mb-1.5 block text-sm font-medium text-slate-700">Satuan <span class="text-rose-600">*</span></label>
        <input id="medication-unit" type="text" name="unit" value="{{ old('unit', $medication->unit ?? '') }}" placeholder="Tablet, botol, strip" required class="w-full text-sm">
        @error('unit') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="medication-price" class="mb-1.5 block text-sm font-medium text-slate-700">Harga (Rp) <span class="text-rose-600">*</span></label>
        <input id="medication-price" type="number" name="price" value="{{ old('price', $medication->price ?? 0) }}" min="0" step="0.01" required class="w-full text-sm">
        @error('price') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="medication-stock" class="mb-1.5 block text-sm font-medium text-slate-700">Stok <span class="text-rose-600">*</span></label>
        <input id="medication-stock" type="number" name="stock" value="{{ old('stock', $medication->stock ?? 0) }}" min="0" required class="w-full text-sm">
        @error('stock') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="medication-dosage" class="mb-1.5 block text-sm font-medium text-slate-700">Dosis standar</label>
        <input id="medication-dosage" type="text" name="dosage" value="{{ old('dosage', $medication->dosage ?? '') }}" class="w-full text-sm">
        @error('dosage') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="medication-usage" class="mb-1.5 block text-sm font-medium text-slate-700">Aturan penggunaan</label>
        <textarea id="medication-usage" name="usage_instructions" rows="3" class="w-full text-sm">{{ old('usage_instructions', $medication->usage_instructions ?? '') }}</textarea>
        @error('usage_instructions') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
    </div>
    @isset($medication)
        <div>
            <label for="medication-active" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
            <select id="medication-active" name="is_active" class="w-full text-sm">
                <option value="1" @selected((string) old('is_active', (int) $medication->is_active) === '1')>Aktif</option>
                <option value="0" @selected((string) old('is_active', (int) $medication->is_active) === '0')>Nonaktif</option>
            </select>
            @error('is_active') <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
    @endisset
</div>
