<?php

namespace App\Http\Requests\Registration;

use App\Models\DoctorSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('registrations.manage') || $this->user()->hasRole('super_admin');
    }

    public function rules(): array
    {
        return [
            // Pasien lama/baru (Bagian 10): kirim patient_id (lama) ATAU data pasien baru.
            'patient_id' => ['nullable', Rule::exists('patients', 'id')->where('status', 'active'), 'required_without:new_patient'],
            'new_patient' => ['nullable', 'array', 'required_without:patient_id'],
            'new_patient.nik' => ['required_with:new_patient', 'digits:16', 'unique:patients,nik'],
            'new_patient.full_name' => ['required_with:new_patient', 'string', 'max:255'],
            'new_patient.gender' => ['required_with:new_patient', Rule::in(['male', 'female'])],
            'new_patient.birth_date' => ['required_with:new_patient', 'date', 'before_or_equal:today'],
            'new_patient.phone' => ['nullable', 'string', 'max:20'],

            'polyclinic_id' => ['required', Rule::exists('polyclinics', 'id')->where('is_active', true)],
            'doctor_id' => [
                'required',
                Rule::exists('doctors', 'id')
                    ->where('status', 'active')
                    ->where('polyclinic_id', $this->input('polyclinic_id')),
            ],
            'doctor_schedule_id' => ['required', 'integer', 'exists:doctor_schedules,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach (['polyclinic_id', 'doctor_id', 'doctor_schedule_id', 'appointment_date'] as $field) {
                if ($validator->errors()->has($field)) {
                    return;
                }
            }

            $scheduleExists = DoctorSchedule::query()
                ->whereKey($this->input('doctor_schedule_id'))
                ->where('doctor_id', $this->input('doctor_id'))
                ->whereDate('schedule_date', $this->input('appointment_date'))
                ->where('status', 'available')
                ->where(fn ($query) => $query->whereNull('polyclinic_id')
                    ->orWhere('polyclinic_id', $this->input('polyclinic_id')))
                ->exists();

            if (! $scheduleExists) {
                $validator->errors()->add('doctor_schedule_id', 'Pilih jadwal aktif untuk dokter, poli, dan tanggal yang dipilih.');
            }
        });
    }
}
