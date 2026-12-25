<?php

namespace App\Http\Requests\Admission;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class DischargeAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('admissions.manage') || $this->user()->hasRole('super_admin');
    }

    public function rules(): array
    {
        return [
            'discharge_date' => ['required', 'date'],
            'discharge_notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $admission = $this->route('inpatient');
            if (
                $admission
                && ! $validator->errors()->has('discharge_date')
                && Carbon::parse($this->input('discharge_date'))->lt($admission->admission_date)
            ) {
                $validator->errors()->add('discharge_date', 'Tanggal keluar tidak boleh sebelum tanggal masuk.');
            }
        });
    }
}
