<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Mengorkestrasi alur pendaftaran (Bagian 10) end-to-end:
 * pasien lama/baru -> pilih poli/dokter/jadwal -> generate nomor antrean -> konfirmasi.
 */
class RegistrationService
{
    public function __construct(
        private readonly NumberGeneratorService $numberGenerator,
        private readonly AuditLogService $audit,
    ) {
    }

    public function register(array $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            $schedule = DoctorSchedule::query()
                ->lockForUpdate()
                ->findOrFail($data['doctor_schedule_id']);

            if (
                $schedule->status !== 'available'
                || (int) $schedule->doctor_id !== (int) $data['doctor_id']
                || $schedule->schedule_date->toDateString() !== $data['appointment_date']
                || ($schedule->polyclinic_id !== null && (int) $schedule->polyclinic_id !== (int) $data['polyclinic_id'])
            ) {
                throw ValidationException::withMessages([
                    'doctor_schedule_id' => 'Jadwal yang dipilih sudah tidak tersedia. Silakan pilih jadwal lain.',
                ]);
            }

            $patient = isset($data['patient_id'])
                ? Patient::findOrFail($data['patient_id'])
                : $this->createPatient($data['new_patient']);

            $appointment = Appointment::create([
                'appointment_code' => $this->numberGenerator->generate('appointments', 'appointment_code', 'APT'),
                'patient_id' => $patient->id,
                'doctor_id' => $schedule->doctor_id,
                'polyclinic_id' => $data['polyclinic_id'],
                'doctor_schedule_id' => $schedule->id,
                'appointment_date' => $data['appointment_date'],
                'appointment_time' => $schedule->start_time,
                'patient_type' => isset($data['patient_id']) ? 'returning' : 'new',
                'status' => 'registered',
                'notes' => $data['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $queueNumber = $this->numberGenerator->generateQueueNumber(
                'queues',
                'queue_number',
                'A',
                $data['polyclinic_id'],
                $data['appointment_date'],
            );

            Queue::create([
                'appointment_id' => $appointment->id,
                'polyclinic_id' => $data['polyclinic_id'],
                'queue_number' => $queueNumber,
                'queue_date' => $data['appointment_date'],
                'status' => 'waiting',
            ]);

            $recipients = User::query()
                ->where('is_active', true)
                ->where('id', '!=', $appointment->created_by)
                ->whereHas('role', fn ($query) => $query->whereIn('slug', ['super_admin', 'admin_rs']))
                ->get();

            if ($appointment->doctor->user && $appointment->doctor->user->id !== $appointment->created_by) {
                $recipients->push($appointment->doctor->user);
            }

            $notification = new SystemNotification(
                'Pendaftaran baru',
                "Antrean {$queueNumber} untuk {$appointment->appointment_date->format('d-m-Y')} telah dibuat.",
                route('queue.index', ['polyclinic_id' => $appointment->polyclinic_id], false),
            );

            foreach ($recipients->unique('id') as $recipient) {
                $recipient->notify($notification);
            }

            $this->audit->log('Registered Appointment', 'appointments', $appointment->id);

            return $appointment->load('queue', 'patient', 'doctor', 'polyclinic');
        });
    }

    private function createPatient(array $data): Patient
    {
        return Patient::create([
            ...$data,
            'medical_record_number' => $this->numberGenerator->generate('patients', 'medical_record_number', 'MR'),
            'status' => 'active',
        ]);
    }
}
