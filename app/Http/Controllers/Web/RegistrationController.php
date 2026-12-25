<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Registration\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(private readonly RegistrationService $registrationService)
    {
    }

    public function index(Request $request): View
    {
        $appointments = Appointment::query()
            ->with(['patient', 'doctor', 'polyclinic', 'queue'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('appointment_date', $request->date('date')), fn ($q) => $q->whereDate('appointment_date', now()))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderBy('appointment_date')
            ->paginate(20)
            ->withQueryString();

        return view('registration.index', compact('appointments'));
    }

    /**
     * Flow: Pasien lama/baru -> Cari/buat pasien -> Pilih poli -> Pilih dokter ->
     * Pilih tanggal -> Pilih jadwal -> Generate nomor antrean -> Konfirmasi (Bagian 10).
     */
    public function create(): View
    {
        $polyclinics = Polyclinic::where('is_active', true)->orderBy('name')->get();
        $selectedPatient = old('patient_id')
            ? Patient::query()->where('status', 'active')->find(old('patient_id'))
            : null;

        return view('registration.create', compact('polyclinics', 'selectedPatient'));
    }

    public function searchPatients(Request $request): JsonResponse
    {
        if (is_string($request->input('q'))) {
            $request->merge(['q' => trim($request->input('q'))]);
        }

        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);
        $search = trim($validated['q']);

        $patients = Patient::query()
            ->where('status', 'active')
            ->where(function ($query) use ($search) {
                $term = "%{$search}%";
                $query->where('full_name', 'like', $term)
                    ->orWhere('medical_record_number', 'like', $term)
                    ->orWhere('nik', 'like', $term);
            })
            ->orderBy('full_name')
            ->limit(10)
            ->get(['id', 'full_name', 'medical_record_number'])
            ->map(fn (Patient $patient): array => [
                'id' => $patient->id,
                'name' => $patient->full_name,
                'medical_record_number' => $patient->medical_record_number,
            ]);

        return response()->json($patients);
    }

    public function doctorsByPolyclinic(Polyclinic $polyclinic)
    {
        return Doctor::where('polyclinic_id', $polyclinic->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function schedulesByDoctor(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where('status', 'active')->where('polyclinic_id', $request->input('polyclinic_id')),
            ],
            'polyclinic_id' => [
                'required',
                'integer',
                Rule::exists('polyclinics', 'id')->where('is_active', true),
            ],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $schedules = DoctorSchedule::query()
            ->where('doctor_id', $validated['doctor_id'])
            ->whereDate('schedule_date', $validated['date'])
            ->where('status', 'available')
            ->where(fn ($query) => $query->whereNull('polyclinic_id')
                ->orWhere('polyclinic_id', $validated['polyclinic_id']))
            ->orderBy('start_time')
            ->get(['id', 'start_time', 'end_time', 'room']);

        return response()->json($schedules);
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $appointment = $this->registrationService->register($request->validated());

        return redirect()->route('registration.show', $appointment)
            ->with('status', "Pendaftaran berhasil. Nomor antrean Anda: {$appointment->queue->queue_number}");
    }

    public function show(Appointment $registration): View
    {
        $registration->load(['patient', 'doctor', 'polyclinic', 'queue', 'doctorSchedule']);

        return view('registration.show', ['appointment' => $registration]);
    }
}
