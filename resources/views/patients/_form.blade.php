{{-- Partial form dipakai oleh create.blade.php & edit.blade.php --}}
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2 border-b border-slate-100 pb-2 pt-1">
        <h3 class="text-sm font-semibold text-slate-900">Identitas pasien</h3>
        <p class="mt-0.5 text-xs text-slate-500">Gunakan data sesuai dokumen identitas resmi.</p>
    </div>
    <div>
        <label for="patient-nik" class="mb-1.5 block text-sm font-medium text-slate-700">NIK <span class="text-rose-600">*</span></label>
        <input id="patient-nik" type="text" name="nik" inputmode="numeric" maxlength="16" value="{{ old('nik', $patient->nik ?? '') }}" required
               aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}" class="w-full text-sm">
        @error('nik') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="patient-full-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap <span class="text-rose-600">*</span></label>
        <input id="patient-full-name" type="text" name="full_name" value="{{ old('full_name', $patient->full_name ?? '') }}" required
               aria-invalid="{{ $errors->has('full_name') ? 'true' : 'false' }}" class="w-full text-sm">
        @error('full_name') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="patient-nickname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama panggilan</label>
        <input id="patient-nickname" type="text" name="nickname" value="{{ old('nickname', $patient->nickname ?? '') }}" class="w-full text-sm">
    </div>
    <div>
        <label for="patient-gender" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis kelamin <span class="text-rose-600">*</span></label>
        <select id="patient-gender" name="gender" required class="w-full text-sm">
            <option value="">Pilih jenis kelamin</option>
            <option value="male" @selected(old('gender', $patient->gender ?? '') === 'male')>Laki-laki</option>
            <option value="female" @selected(old('gender', $patient->gender ?? '') === 'female')>Perempuan</option>
        </select>
        @error('gender') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="patient-birth-place" class="mb-1.5 block text-sm font-medium text-slate-700">Tempat lahir</label>
        <input id="patient-birth-place" type="text" name="birth_place" value="{{ old('birth_place', $patient->birth_place ?? '') }}" class="w-full text-sm">
    </div>
    <div>
        <label for="patient-birth-date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal lahir <span class="text-rose-600">*</span></label>
        <input id="patient-birth-date" type="date" name="birth_date" max="{{ now()->toDateString() }}"
               value="{{ old('birth_date', isset($patient) && $patient->birth_date ? $patient->birth_date->toDateString() : '') }}" required
               aria-invalid="{{ $errors->has('birth_date') ? 'true' : 'false' }}" class="w-full text-sm">
        @error('birth_date') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2 border-b border-slate-100 pb-2 pt-2">
        <h3 class="text-sm font-semibold text-slate-900">Kontak dan alamat</h3>
        <p class="mt-0.5 text-xs text-slate-500">Informasi ini membantu petugas menghubungi pasien.</p>
    </div>
    <div class="md:col-span-2">
        <label for="patient-address" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat</label>
        <textarea id="patient-address" name="address" rows="3" class="w-full text-sm">{{ old('address', $patient->address ?? '') }}</textarea>
    </div>
    <div>
        <label for="patient-phone" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor telepon</label>
        <input id="patient-phone" type="tel" name="phone" value="{{ old('phone', $patient->phone ?? '') }}" class="w-full text-sm">
        @error('phone') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="patient-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
        <input id="patient-email" type="email" name="email" value="{{ old('email', $patient->email ?? '') }}" class="w-full text-sm">
        @error('email') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2 border-b border-slate-100 pb-2 pt-2">
        <h3 class="text-sm font-semibold text-slate-900">Informasi kesehatan dan tambahan</h3>
    </div>
    <div>
        <label for="patient-blood-type" class="mb-1.5 block text-sm font-medium text-slate-700">Golongan darah</label>
        <select id="patient-blood-type" name="blood_type" class="w-full text-sm">
            @foreach (['unknown' => 'Tidak diketahui', 'A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O'] as $value => $label)
                <option value="{{ $value }}" @selected(old('blood_type', $patient->blood_type ?? 'unknown') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="patient-marital-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status perkawinan</label>
        <select id="patient-marital-status" name="marital_status" class="w-full text-sm">
            <option value="">-</option>
            @foreach (['single' => 'Belum Menikah', 'married' => 'Menikah', 'divorced' => 'Cerai', 'widowed' => 'Janda/Duda'] as $value => $label)
                <option value="{{ $value }}" @selected(old('marital_status', $patient->marital_status ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="patient-occupation" class="mb-1.5 block text-sm font-medium text-slate-700">Pekerjaan</label>
        <input id="patient-occupation" type="text" name="occupation" value="{{ old('occupation', $patient->occupation ?? '') }}" class="w-full text-sm">
        @error('occupation') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="patient-allergies" class="mb-1.5 block text-sm font-medium text-slate-700">Alergi</label>
        <input id="patient-allergies" type="text" name="allergies" value="{{ old('allergies', $patient->allergies ?? '') }}" placeholder="Contoh: alergi penisilin" class="w-full text-sm">
        @error('allergies') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="patient-emergency-contact" class="mb-1.5 block text-sm font-medium text-slate-700">Nama kontak darurat</label>
        <input id="patient-emergency-contact" type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name ?? '') }}" class="w-full text-sm">
        @error('emergency_contact_name') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="patient-emergency-phone" class="mb-1.5 block text-sm font-medium text-slate-700">Telepon kontak darurat</label>
        <input id="patient-emergency-phone" type="tel" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone ?? '') }}" class="w-full text-sm">
        @error('emergency_contact_phone') <p class="app-validation-error">{{ $message }}</p> @enderror
    </div>
    @isset($patient)
        <div>
            <label for="patient-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
            <select id="patient-status" name="status" class="w-full text-sm">
                <option value="active" @selected(old('status', $patient->status) === 'active')>Aktif</option>
                <option value="inactive" @selected(old('status', $patient->status) === 'inactive')>Nonaktif</option>
            </select>
            @error('status') <p class="app-validation-error">{{ $message }}</p> @enderror
        </div>
    @endisset
</div>
