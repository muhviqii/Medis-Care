<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2 border-b border-slate-100 pb-2 pt-1">
        <h3 class="text-sm font-semibold text-slate-900">Identitas dan kredensial</h3>
        <p class="mt-0.5 text-xs text-slate-500">Masukkan nama dan nomor registrasi sesuai dokumen profesional.</p>
    </div>
    <div class="md:col-span-2">
        <label for="doctor-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap (dengan gelar) <span class="text-rose-600">*</span></label>
        <input id="doctor-name" type="text" name="name" value="{{ old('name', $doctor->name ?? '') }}" required
               aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" class="w-full text-sm">
        @error('name') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="doctor-nip" class="mb-1.5 block text-sm font-medium text-slate-700">NIP</label>
        <input id="doctor-nip" type="text" name="nip" value="{{ old('nip', $doctor->nip ?? '') }}" class="w-full text-sm">
        @error('nip') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="doctor-str" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor STR</label>
        <input id="doctor-str" type="text" name="str_number" value="{{ old('str_number', $doctor->str_number ?? '') }}" class="w-full text-sm">
    </div>
    <div>
        <label for="doctor-sip" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor SIP</label>
        <input id="doctor-sip" type="text" name="sip_number" value="{{ old('sip_number', $doctor->sip_number ?? '') }}" class="w-full text-sm">
    </div>
    <div>
        <label for="doctor-specialty" class="mb-1.5 block text-sm font-medium text-slate-700">Spesialisasi <span class="text-rose-600">*</span></label>
        <select id="doctor-specialty" name="specialty_id" required class="w-full text-sm">
            <option value="">-- Pilih --</option>
            @foreach ($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected(old('specialty_id', $doctor->specialty_id ?? '') == $specialty->id)>{{ $specialty->name }}</option>
            @endforeach
        </select>
        @error('specialty_id') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="doctor-polyclinic" class="mb-1.5 block text-sm font-medium text-slate-700">Poli</label>
        <select id="doctor-polyclinic" name="polyclinic_id" class="w-full text-sm">
            <option value="">-- Pilih --</option>
            @foreach ($polyclinics as $polyclinic)
                <option value="{{ $polyclinic->id }}" @selected(old('polyclinic_id', $doctor->polyclinic_id ?? '') == $polyclinic->id)>{{ $polyclinic->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="doctor-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
        <input id="doctor-email" type="email" name="email" value="{{ old('email', $doctor->email ?? '') }}" class="w-full text-sm">
        @error('email') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="doctor-phone" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor telepon</label>
        <input id="doctor-phone" type="tel" name="phone" value="{{ old('phone', $doctor->phone ?? '') }}" class="w-full text-sm">
    </div>
    <div class="md:col-span-2 border-b border-slate-100 pb-2 pt-2">
        <h3 class="text-sm font-semibold text-slate-900">Profil dan status praktik</h3>
    </div>
    <div>
        <label for="doctor-photo" class="mb-1.5 block text-sm font-medium text-slate-700">Foto profil</label>
        <input id="doctor-photo" type="file" name="photo" accept="image/*" class="w-full text-sm">
        <p class="mt-1 text-xs text-slate-500">Format gambar, maksimal 2 MB.</p>
        @error('photo') <p class="app-validation-error">{{ $message }}</p> @enderror
        @if (isset($doctor) && $doctor->photo)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($doctor->photo) }}"
                 alt="Foto {{ $doctor->name }}" class="mt-3 h-16 w-16 rounded-2xl object-cover ring-1 ring-slate-200">
        @endif
    </div>
    <div>
        <label for="doctor-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status <span class="text-rose-600">*</span></label>
        <select id="doctor-status" name="status" required class="w-full text-sm">
            @foreach (['active' => 'Aktif', 'on_leave' => 'Cuti', 'inactive' => 'Nonaktif'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $doctor->status ?? 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
</div>
