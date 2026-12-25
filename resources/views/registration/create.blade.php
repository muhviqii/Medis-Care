<x-layouts.app title="Pendaftaran Pasien">
    <div class="mx-auto max-w-3xl" x-data="patientLookup"
         data-patient-search-url="{{ route('registration.patients.search') }}"
         data-patient-mode="{{ old('new_patient') && ! old('patient_id') ? 'new' : 'existing' }}"
         data-initial-search="{{ old('patient_search') }}"
         data-selected-patient-id="{{ $selectedPatient?->id ?? '' }}"
         data-selected-patient-name="{{ $selectedPatient?->full_name ?? '' }}"
         data-selected-patient-record="{{ $selectedPatient?->medical_record_number ?? '' }}"
         data-schedules-url="{{ route('registration.schedules') }}"
         data-selected-schedule-id="{{ old('doctor_schedule_id') }}">
        <x-page-heading title="Pendaftaran kunjungan" eyebrow="Layanan pasien" description="Pilih pasien, poli, dan dokter untuk membuat kunjungan serta nomor antrean.">
            <a href="{{ route('registration.index') }}" class="app-button-secondary">Kembali ke daftar</a>
        </x-page-heading>

        <form method="POST" action="{{ route('registration.store') }}" class="app-form-card max-w-3xl space-y-6"
              data-registration-form
              data-doctors-url-template="{{ url('/registration/polyclinics/__id__/doctors') }}"
              data-selected-doctor-id="{{ old('doctor_id') }}"
              @submit="validateBeforeSubmit($event)">
            @csrf

            <fieldset>
                <legend class="mb-2 text-sm font-semibold text-slate-800">Data pasien</legend>
                <div class="mb-4 grid grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1">
                    <button type="button" @click="setPatientMode('existing')"
                            :aria-pressed="patientMode === 'existing'"
                            :class="patientMode === 'existing' ? 'bg-white text-teal-800 shadow-sm' : 'text-slate-600'"
                            class="min-h-11 rounded-lg px-3 text-sm font-medium transition">
                        Pasien lama
                    </button>
                    <button type="button" @click="setPatientMode('new')"
                            :aria-pressed="patientMode === 'new'"
                            :class="patientMode === 'new' ? 'bg-white text-teal-800 shadow-sm' : 'text-slate-600'"
                            class="min-h-11 rounded-lg px-3 text-sm font-medium transition">
                        Pasien baru
                    </button>
                </div>

                <div x-show="patientMode === 'existing'" class="space-y-3">
                    <label for="patient-search" class="block text-sm font-medium text-slate-700">Cari pasien</label>
                    <p class="-mt-2 text-xs text-slate-500">Cari menggunakan nama, nomor rekam medis, atau NIK.</p>
                    <input id="patient-search" name="patient_search" type="search" autocomplete="off"
                           value="{{ old('patient_search') }}" x-model="searchTerm" @input="searchPatients()"
                           role="combobox" aria-autocomplete="list" aria-controls="patient-search-results"
                           :aria-expanded="results.length > 0"
                           placeholder="Contoh: Siti Aminah atau MR-2026-000001"
                           class="w-full px-4 py-3 text-sm">
                    <input type="hidden" name="patient_id" :value="patientMode === 'existing' && selectedPatient ? selectedPatient.id : ''">

                    <p x-cloak x-show="loading" role="status" class="text-xs text-slate-500">Mencari pasien...</p>
                    <p x-cloak x-show="searchError" x-text="searchError" role="alert" class="text-xs text-rose-700"></p>

                    <div x-cloak x-show="results.length > 0" id="patient-search-results" role="listbox"
                         class="max-h-60 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-lg">
                        <template x-for="patient in results" :key="patient.id">
                            <button type="button" role="option" aria-selected="false"
                                    @click="selectPatient(patient)"
                                    class="flex min-h-14 w-full items-center justify-between gap-3 border-b border-slate-100 px-4 py-2 text-left last:border-0 hover:bg-teal-50">
                                <span>
                                    <span class="block text-sm font-medium text-slate-800" x-text="patient.name"></span>
                                    <span class="mt-0.5 block text-xs text-slate-500" x-text="patient.medical_record_number"></span>
                                </span>
                                <span aria-hidden="true" class="text-teal-700">&rarr;</span>
                            </button>
                        </template>
                    </div>
                    <p x-cloak x-show="!loading && !searchError && searchTerm.trim().length >= 2 && results.length === 0 && !selectedPatient"
                       class="rounded-xl bg-slate-50 px-4 py-3 text-xs text-slate-500">
                        Pasien tidak ditemukan. Periksa kembali pencarian atau daftarkan sebagai pasien baru.
                    </p>

                    <div x-cloak x-show="selectedPatient" class="flex items-center justify-between gap-3 rounded-xl border border-teal-200 bg-teal-50/70 px-4 py-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-teal-700">Pasien dipilih</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedPatient && selectedPatient.name"></p>
                            <p class="text-xs text-slate-600" x-text="selectedPatient && selectedPatient.medical_record_number"></p>
                        </div>
                        <button type="button" @click="clearSelection()" class="min-h-9 rounded-lg px-3 text-xs font-medium text-slate-600 hover:bg-white">
                            Ganti
                        </button>
                    </div>
                </div>

                <div x-cloak x-show="patientMode === 'new'" class="space-y-4">
                    <p class="text-xs leading-5 text-slate-500">Lengkapi identitas dasar pasien baru. Nomor rekam medis akan dibuat otomatis.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="new-patient-nik" class="mb-1.5 block text-sm font-medium text-slate-700">NIK <span class="text-rose-600">*</span></label>
                            <input id="new-patient-nik" type="text" name="new_patient[nik]" inputmode="numeric" maxlength="16"
                                   value="{{ old('new_patient.nik') }}" :required="patientMode === 'new'" :disabled="patientMode !== 'new'"
                                   class="w-full px-4 py-3 text-sm" placeholder="16 digit NIK">
                            @error('new_patient.nik') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-patient-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap <span class="text-rose-600">*</span></label>
                            <input id="new-patient-name" type="text" name="new_patient[full_name]" value="{{ old('new_patient.full_name') }}"
                                   :required="patientMode === 'new'" :disabled="patientMode !== 'new'"
                                   class="w-full px-4 py-3 text-sm" placeholder="Nama sesuai identitas">
                            @error('new_patient.full_name') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-patient-gender" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis kelamin <span class="text-rose-600">*</span></label>
                            <select id="new-patient-gender" name="new_patient[gender]" :required="patientMode === 'new'" :disabled="patientMode !== 'new'" class="w-full px-4 py-3 text-sm">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="male" @selected(old('new_patient.gender') === 'male')>Laki-laki</option>
                                <option value="female" @selected(old('new_patient.gender') === 'female')>Perempuan</option>
                            </select>
                            @error('new_patient.gender') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-patient-birth-date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal lahir <span class="text-rose-600">*</span></label>
                            <input id="new-patient-birth-date" type="date" name="new_patient[birth_date]" max="{{ now()->toDateString() }}"
                                   value="{{ old('new_patient.birth_date') }}" :required="patientMode === 'new'" :disabled="patientMode !== 'new'" class="w-full px-4 py-3 text-sm">
                            @error('new_patient.birth_date') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="new-patient-phone" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor telepon</label>
                            <input id="new-patient-phone" type="tel" name="new_patient[phone]" value="{{ old('new_patient.phone') }}"
                                   autocomplete="tel" :disabled="patientMode !== 'new'" class="w-full px-4 py-3 text-sm" placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="space-y-4 border-t border-slate-100 pt-5">
                <legend class="mb-1 text-sm font-semibold text-slate-800">Jadwal kunjungan</legend>
                <div>
                    <label for="polyclinic_id" class="mb-1.5 block text-sm font-medium text-slate-700">Poli <span class="text-rose-600">*</span></label>
                    <select name="polyclinic_id" id="polyclinic_id" required class="w-full px-4 py-3 text-sm">
                        <option value="">Pilih poli</option>
                        @foreach ($polyclinics as $polyclinic)
                            <option value="{{ $polyclinic->id }}" @selected((string) old('polyclinic_id') === (string) $polyclinic->id)>{{ $polyclinic->name }}</option>
                        @endforeach
                    </select>
                    @error('polyclinic_id') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="doctor_id" class="mb-1.5 block text-sm font-medium text-slate-700">Dokter <span class="text-rose-600">*</span></label>
                    <select name="doctor_id" id="doctor_id" required disabled class="w-full px-4 py-3 text-sm disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500">
                        <option value="">Pilih poli terlebih dahulu</option>
                    </select>
                    <p data-doctor-status aria-live="polite" class="mt-1 text-xs text-rose-700"></p>
                    @error('doctor_id') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="appointment_date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal kunjungan <span class="text-rose-600">*</span></label>
                    <input id="appointment_date" type="date" name="appointment_date" min="{{ now()->toDateString() }}"
                           value="{{ old('appointment_date', now()->toDateString()) }}" required class="w-full px-4 py-3 text-sm">
                    @error('appointment_date') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="doctor_schedule_id" class="mb-1.5 block text-sm font-medium text-slate-700">Jadwal praktik <span class="text-rose-600">*</span></label>
                    <select id="doctor_schedule_id" name="doctor_schedule_id" required disabled class="w-full px-4 py-3 text-sm disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500">
                        <option value="">Pilih poli, dokter, dan tanggal terlebih dahulu</option>
                    </select>
                    <p data-schedule-status aria-live="polite" class="mt-1 text-xs text-rose-700"></p>
                    @error('doctor_schedule_id') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="notes" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan <span class="text-slate-400">(opsional)</span></label>
                    <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-3 text-sm" placeholder="Tambahkan informasi yang perlu diketahui petugas">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            <button type="submit" class="w-full rounded-xl bg-teal-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">
                Daftarkan dan ambil nomor antrean
            </button>
        </form>
    </div>
</x-layouts.app>
