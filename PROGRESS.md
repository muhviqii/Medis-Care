# Progress MedisCare SIMRS

## Tahap 1 — SELESAI ✅
- Struktur folder Laravel lengkap (app, database, resources, routes, tests, public)
- `composer.json` (Laravel 11, Sanctum, DomPDF, Maatwebsite Excel)
- `.env.example`
- **28 file migration** mencakup seluruh tabel wajib:
  users, roles, permissions, role_permissions, specialties, polyclinics, doctors, nurses,
  patients, rooms, beds, doctor_schedules, appointments, queues, medical_records (+ revisions),
  diagnoses, medical_actions, medications, prescriptions, prescription_items,
  laboratory_orders/results, radiology_orders/results, admissions, invoices, invoice_items,
  payments, notifications, audit_logs — plus tabel bawaan Laravel (cache, jobs, sessions,
  personal_access_tokens).
- **28 Eloquent Model** dengan relasi lengkap sesuai spesifikasi (Patient hasMany
  MedicalRecord/Appointment/Admission/Invoice, Doctor hasMany MedicalRecord/DoctorSchedule,
  Admission belongsTo Patient/Bed, Invoice hasMany InvoiceItem, Prescription hasMany
  PrescriptionItem, dst).
- Soft delete diterapkan pada: users, doctors, nurses, patients, medications.
- Audit trail rekam medis: tabel `medical_record_revisions` (perubahan dicatat, tidak pernah
  hard delete).

## Tahap 2 — SELESAI ✅
- `bootstrap/app.php` (Laravel 11 style) + registrasi middleware alias `role` & `permission`
- Middleware: `CheckRole`, `CheckPermission` (otorisasi backend, bukan sekadar sembunyikan tombol
  di frontend), `EnsureSessionIsFresh` (idle session timeout 30 menit)
- Policy: `PatientPolicy`, `MedicalRecordPolicy` (dokter hanya lihat pasien miliknya sendiri,
  petugas administrasi tidak bisa lihat rekam medis klinis sama sekali), `DoctorPolicy`,
  `InvoicePolicy`, `ReportPolicy` (manajemen: agregat saja), `AuditLogPolicy` — didaftarkan di
  `AuthServiceProvider` + Gate untuk laporan/audit log
- `LoginRequest` dengan rate limiting (5x/menit) + lockout event, `ChangePasswordRequest`
- Controller: `LoginController`, `ForgotPasswordController`, `ResetPasswordController`,
  `ProfileController` (update profil, ubah password), `DashboardController` (placeholder,
  routing berbeda per role)
- `AuditLogService` terpusat, dipanggil saat login/logout/ubah password
- Seeder: `RoleSeeder` (7 role), `PermissionSeeder` (17 permission + mapping ke role, petugas
  administrasi & manajemen sengaja TIDAK diberi akses rekam medis), `UserSeeder` (1 akun demo
  per role, password default `Password123` — **wajib diganti sebelum production**)
- Routes: `web.php` (login/forgot/reset/dashboard/profile, group `guest` & `auth` middleware),
  `api.php` (Sanctum, endpoint `/api/user`)
- Views mobile-first: layout `x-layouts.guest` & `x-layouts.app` (bottom nav mobile + sidebar
  desktop, Bagian 30), halaman login/forgot-password/reset-password/profile, placeholder
  dashboard per role
- Frontend tooling: `package.json`, `vite.config.js`, `tailwind.config.js`, `app.css`, `app.js`
  (Alpine.js + pendaftaran service worker awal untuk PWA)
- Test: `AuthenticationTest` (login sukses/gagal, akun nonaktif, rate limiting),
  `AuthorizationTest` (dokter tidak bisa lihat rekam medis dokter lain, petugas administrasi
  diblokir dari rekam medis) + factory pendukung (Role, User, Doctor, Patient, MedicalRecord)

## Tahap 3 — SELESAI ✅
- `NumberGeneratorService`: generator nomor otomatis terpusat (MR-YYYY-000001, EMR-YYYY-000001,
  dst) memakai `lockForUpdate()` dalam transaction agar aman dari race condition, plus generator
  nomor antrean harian per poli (dipakai Tahap 5)
- `StorePatientRequest` / `UpdatePatientRequest`: validasi NIK 16 digit unik, tanggal lahir tidak
  boleh di masa depan, email valid
- `PatientController`: index (search nama/NIK/no.RM + filter status + pagination), create,
  store (nomor RM otomatis), show (riwayat kunjungan & rekam medis), edit, update,
  destroy (nonaktifkan + soft delete, **bukan** hard delete)
- `StoreMedicalRecordRequest` / `UpdateMedicalRecordRequest`: validasi tanda vital, follow-up
  date tidak boleh sebelum tanggal pemeriksaan, nested diagnosis & tindakan
- `MedicalRecordController`: create, store (dengan diagnosis & tindakan dalam satu transaction),
  show, edit, update — **setiap update dicatat sebagai revisi** di `medical_record_revisions`
  (audit trail), tidak ada method `destroy` (rekam medis tidak pernah dihapus permanen, sesuai
  `MedicalRecordPolicy::delete()` yang selalu `false`)
- Routes `/patients*` dan `/medical-records*` dibungkus middleware `permission:patients.view`,
  `permission:patients.manage`, `permission:medical_records.view`,
  `permission:medical_records.manage` — konsisten dengan mapping role di `PermissionSeeder`
- View mobile-first: `patients/index` (card mobile + table desktop, search, pagination),
  `patients/_form` (partial dipakai create & edit), `patients/create`, `patients/edit`,
  `patients/show`; `medical-records/create`, `show`, `edit`
- Factory tambahan: Doctor, Patient, MedicalRecord sudah dipakai sebagai fondasi test
- Test: `PatientCrudTest` (nomor RM otomatis, validasi NIK/tanggal lahir, petugas administrasi
  diblokir buat pasien, delete = nonaktifkan bukan hard delete),
  `MedicalRecordAuditTrailTest` (update tercatat sebagai revisi, tidak pernah hard delete)

**Catatan**: form rekam medis untuk sekarang masih meminta ID Dokter secara manual (input
number) karena dropdown dokter aktif baru tersedia setelah Tahap 4 (Modul Dokter). Ini akan
dirapikan otomatis begitu Tahap 4 selesai.

## Tahap 4 — SELESAI ✅
- `StoreDoctorRequest` / `UpdateDoctorRequest`: validasi NIP/email unik per dokter
- `DoctorController`: CRUD lengkap, search nama, filter spesialisasi & status, nomor dokter
  otomatis (DOK-000001), nonaktifkan (bukan hard delete)
- `StoreDoctorScheduleRequest` / `UpdateDoctorScheduleRequest`: validasi jam selesai > jam mulai
  (Bagian 35)
- `DoctorScheduleController`: tampilan daily/weekly/monthly (grouped per tanggal), create/update
  dengan **deteksi bentrok jadwal** (`DoctorSchedule::conflicting()` scope) — jika bentrok,
  tampilkan warning dan minta konfirmasi eksplisit (`force`) sebelum tetap menyimpan; `markLeave()`
  untuk mencatat cuti dokter atas rentang tanggal (generate banyak schedule sekaligus)
- Update `medical-records/create.blade.php`: ID Dokter manual diganti dropdown dokter aktif
- Seeder: `SpecialtySeeder` (5 spesialisasi), `PolyclinicSeeder` (5 poli), `DoctorSeeder`
  (7 dokter dummy sesuai Bagian 34), didaftarkan di `DatabaseSeeder`
- Factory: Specialty, Polyclinic, Nurse, DoctorSchedule
- View mobile-first: `doctors/index` (card grid, search+filter), `_form`, `create`, `edit`,
  `show` (jadwal mendatang); `schedules/index` (tab daily/weekly/monthly), `create` (warning
  bentrok + checkbox "tetap simpan"), `edit`
- Test: `DoctorCrudTest` (nomor otomatis, dokter tidak bisa buat dokter baru),
  `ScheduleConflictTest` (bentrok terdeteksi & diblokir default, force override, validasi jam)

## Tahap 5 — SELESAI ✅
- `NumberGeneratorService::generateQueueNumber()`: nomor antrean harian per poli (A-001, A-002,
  reset otomatis per tanggal), aman dari race condition
- `RegistrationService`: mengorkestrasi seluruh flow pendaftaran (Bagian 10) dalam satu
  transaction — pasien lama ATAU buat pasien baru, pilih poli, dokter, tanggal, generate nomor
  antrean, sampai konfirmasi
- `StoreAppointmentRequest`: validasi pasien lama (`patient_id`) atau pasien baru (`new_patient.*`
  dengan validasi NIK/tanggal lahir yang sama seperti modul Pasien) — salah satu wajib diisi
- `RegistrationController`: index (filter tanggal & status), create (form multi-tahap dengan
  Alpine.js tab pasien lama/baru + fetch dinamis daftar dokter berdasar poli dipilih), store,
  show (halaman konfirmasi menampilkan nomor antrean besar)
- `QueueController`: dashboard antrean per poli — nomor saat ini, nomor berikutnya, daftar
  menunggu; aksi **panggil**, **lewati**, **panggil ulang**, **selesaikan** (menyelesaikan antrean
  otomatis menutup status appointment terkait)
- Permission `queues.manage` ditambahkan ke role `dokter` (Bagian 11: dokter dapat memanggil
  antrean sendiri), selain `petugas_pendaftaran`
- View mobile-first: `registration/index`, `create` (flow interaktif), `show` (kartu konfirmasi
  nomor antrean besar); `queue/index` (kartu nomor saat ini/berikutnya + tombol aksi)
- Factory: Appointment, Queue
- Test: `RegistrationAndQueueTest` — nomor antrean berurutan (A-001, A-002, ...), pendaftaran
  pasien baru otomatis membuat No. RM, flow panggil→selesai pada dashboard antrean

## Tahap 6 — SELESAI ✅
- **Kamar & Bed**: `RoomController` dengan dashboard visual (hitung available/occupied/
  cleaning/maintenance sesuai Bagian 15), `StoreRoomRequest` membuat ruangan + N bed sekaligus,
  update status bed manual (dropdown per bed langsung submit)
- **Rawat Inap**: `AdmissionController` — pendaftaran rawat inap dalam transaction dengan
  `lockForUpdate()` pada bed (mencegah race condition double-booking, bed langsung ditandai
  `occupied`), pemulangan pasien (`discharge`) memindahkan bed ke status `cleaning` (bukan
  langsung `available` — staf kebersihan yang menandai selesai lewat dashboard kamar)
- **Rawat Jalan**: `OutpatientController` sebagai pusat tampilan satu kunjungan dari
  Pendaftaran→Antrean→Pemeriksaan→Rekam Medis→selesai (Bagian 13), transisi status appointment
  (`in_service`, `completed`) yang otomatis menutup antrean terkait
- Routes: `/rooms*`, `/inpatient*` (permission `admissions.manage`), `/outpatient*`
- Seeder: `RoomSeeder` (5 ruangan dummy lintas kelas & gedung dengan bed masing-masing)
- Factory: Room, Bed, Admission
- View mobile-first: `rooms/index` (dashboard visual + dropdown ubah status bed), `rooms/create`,
  `inpatient/index`, `create`, `show` (aksi pulangkan pasien); `outpatient/index`, `show`
  (tombol Mulai Pemeriksaan → tautan Rekam Medis → Selesai)
- Test: `InpatientAndBedTest` — admit menandai bed occupied, discharge memindahkan bed ke
  cleaning (bukan langsung available), bed yang sudah occupied tidak bisa di-double-booking

## Tahap 7 — SELESAI ✅
- **Resep & Obat**: `MedicationController` CRUD (kode OBT-000001 otomatis, kategori, satuan,
  harga, stok, dosis, aturan pakai); `config/pharmacy.php` dengan flag `validate_stock`
  (env `PHARMACY_VALIDATE_STOCK`) — saat aktif, `PrescriptionController::store` menolak resep
  yang melebihi stok tersedia per obat (Bagian 16); `dispense()` mengurangi stok secara atomic
  dengan `lockForUpdate()` saat obat diserahkan ke pasien
- **Laboratorium**: `LaboratoryController` — buat permintaan dari rekam medis, ubah status
  requested→processing→completed, input banyak parameter hasil sekaligus (nilai, nilai normal,
  satuan)
- **Radiologi**: `RadiologyController` — buat permintaan, input hasil (temuan + kesimpulan),
  **file hasil disimpan di disk `local` (bukan publik)** dan hanya bisa diunduh lewat route
  terautentikasi `radiology.download` (Bagian 18 & 28 — tidak ada URL publik langsung ke file
  medis)
- Routes: `/medications*`, `/prescriptions*` (permission `pharmacy.manage`), `/laboratory*`
  (permission `laboratory.manage`), `/radiology*` (permission `radiology.manage`)
- Seeder: `MedicationSeeder` (10 obat dummy sesuai Bagian 34)
- Factory: Medication, LaboratoryOrder
- View mobile-first: `pharmacy/medications` (index+form), `pharmacy/prescriptions/create`
  (Alpine.js — tambah/hapus baris obat dinamis), `laboratory` (index/create/show dengan input
  hasil dinamis), `radiology` (index/create/show dengan upload & unduh file aman)
- Test: `PharmacyStockTest` — resep ditolak saat stok kurang & validasi aktif, resep tetap
  diizinkan saat validasi dimatikan lewat config, dispense mengurangi stok dengan benar

## Tahap 8 — SELESAI ✅
- `BillingService`: menyusun invoice otomatis dari layanan yang sudah diberikan — rawat jalan
  (tindakan medis, obat dari resep, laboratorium, radiologi) dan rawat inap (biaya kamar
  dihitung per hari dari `daily_rate` x lama rawat); idempotent lewat `firstOrCreate` +
  hitung ulang total setiap kali dipanggil (`recalculateTotals`)
- `InvoiceController`: index (filter status), generate dari appointment/admission, show (rincian
  item + ringkasan subtotal/diskon/pajak/total/sisa)
- `StorePaymentRequest`: **jumlah pembayaran tidak boleh melebihi sisa tagihan** (Bagian 35,
  validasi `max` dinamis berdasarkan `remainingBalance()`)
- `PaymentController`: dummy payment gateway (Bagian 20) — nomor referensi dibuat otomatis
  jika tidak diisi, status invoice otomatis `partial`/`paid` sesuai akumulasi pembayaran;
  **tidak ada kolom data kartu pembayaran sensitif apa pun** di tabel `payments`
  (hanya method, reference_number, amount)
- Tombol "Buat/Perbarui Invoice" ditambahkan ke halaman rawat jalan (setelah selesai) dan
  rawat inap (setelah pasien pulang)
- Routes: `/invoices*`, `/payments*` dibungkus middleware `permission:billing.manage`
- View mobile-first: `billing/invoices/index`, `show` (rincian item, form pembayaran, riwayat
  pembayaran)
- Factory: Invoice, Payment
- Test: `BillingAndPaymentTest` — pembayaran tidak bisa melebihi sisa tagihan, pembayaran penuh
  → status paid, pembayaran sebagian → status partial, memastikan tidak ada kolom data kartu
  sensitif di skema database

## Tahap 9 — SELESAI ✅
- Dashboard menggunakan `ReportMetricsService` untuk ringkasan operasional dan grafik Chart.js, dengan data finansial hanya untuk role yang berhak.
- Laporan, notifikasi, dan audit log tersedia dengan pembatasan akses agregat/role.
- Test feature mencakup laporan, notifikasi, autentikasi, audit log, dan ringkasan modul.

## Tahap 10 — SELESAI ✅
- UI mobile-first Blade, Tailwind, dan Alpine.js diterapkan di halaman operasional.
- PWA memiliki manifest, ikon, dan service worker. Hanya aset statis yang di-cache; halaman terautentikasi dan data klinis tidak di-cache offline.
- Halaman offline menjelaskan bahwa data pasien tidak tersedia tanpa koneksi.

## Tahap 11 — SELESAI ✅
- Seeder dan factory tersedia untuk data referensi dan pengujian modul.
- Dokumentasi setup lokal tersedia di `README.md`.
- Pengujian otomatis mencakup alur pendaftaran, antrean, rekam medis, rawat jalan/inap, farmasi, pembayaran, otorisasi, dan audit trail.

## Catatan pemeliharaan
- Sebelum rilis, jalankan `php artisan test`, `php artisan view:cache`, dan `npm run build`.
- Ganti kredensial demo, gunakan HTTPS, dan sesuaikan konfigurasi database serta email untuk lingkungan tujuan.
