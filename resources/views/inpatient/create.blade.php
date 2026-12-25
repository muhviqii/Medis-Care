<x-layouts.app title="Rawat Inap Baru">
    <x-page-heading title="Pendaftaran rawat inap" eyebrow="Perawatan pasien" description="Pilih pasien, dokter penanggung jawab, dan tempat tidur yang tersedia.">
        <a href="{{ route('inpatient.index') }}" class="app-button-secondary">Kembali ke daftar</a>
    </x-page-heading>

    <form method="POST" action="{{ route('inpatient.store') }}" class="app-form-card max-w-3xl">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="patient_id" class="mb-1.5 block text-sm font-medium text-slate-700">Pasien <span class="text-rose-600">*</span></label>
                <select id="patient_id" name="patient_id" required aria-invalid="{{ $errors->has('patient_id') ? 'true' : 'false' }}" class="w-full">
                    <option value="">Pilih pasien aktif</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" @selected((string) old('patient_id') === (string) $patient->id)>
                            {{ $patient->full_name }} — {{ $patient->medical_record_number }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <p class="app-validation-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="doctor_id" class="mb-1.5 block text-sm font-medium text-slate-700">Dokter penanggung jawab <span class="text-rose-600">*</span></label>
                <select id="doctor_id" name="doctor_id" required aria-invalid="{{ $errors->has('doctor_id') ? 'true' : 'false' }}" class="w-full">
                    <option value="">Pilih dokter aktif</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected((string) old('doctor_id') === (string) $doctor->id)>
                            {{ $doctor->name }}{{ $doctor->specialty ? ' — '.$doctor->specialty->name : '' }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id') <p class="app-validation-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="bed_id" class="mb-1.5 block text-sm font-medium text-slate-700">Tempat tidur <span class="text-rose-600">*</span></label>
                <select id="bed_id" name="bed_id" required aria-invalid="{{ $errors->has('bed_id') ? 'true' : 'false' }}" class="w-full">
                    <option value="">Pilih bed tersedia</option>
                    @foreach ($availableBeds as $bed)
                        <option value="{{ $bed->id }}" @selected((string) old('bed_id') === (string) $bed->id)>
                            {{ $bed->room->building }} / {{ $bed->room->room_number }} — Bed {{ $bed->bed_number }} ({{ strtoupper(str_replace('_', ' ', $bed->room->room_class)) }})
                        </option>
                    @endforeach
                </select>
                @error('bed_id') <p class="app-validation-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="admission_date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal masuk <span class="text-rose-600">*</span></label>
                <input id="admission_date" type="datetime-local" name="admission_date" value="{{ old('admission_date', now()->format('Y-m-d\TH:i')) }}" required
                       aria-invalid="{{ $errors->has('admission_date') ? 'true' : 'false' }}" class="w-full">
                @error('admission_date') <p class="app-validation-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="diagnosis" class="mb-1.5 block text-sm font-medium text-slate-700">Diagnosis awal</label>
                <textarea id="diagnosis" name="diagnosis" rows="3" aria-invalid="{{ $errors->has('diagnosis') ? 'true' : 'false' }}" class="w-full">{{ old('diagnosis') }}</textarea>
                @error('diagnosis') <p class="app-validation-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="app-form-actions">
            <a href="{{ route('inpatient.index') }}" class="app-button-secondary">Batal</a>
            <button type="submit" class="app-button-primary">Daftarkan rawat inap</button>
        </div>
    </form>
</x-layouts.app>
