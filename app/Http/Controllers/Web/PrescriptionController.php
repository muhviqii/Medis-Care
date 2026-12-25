<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\StorePrescriptionRequest;
use App\Models\Medication;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Services\AuditLogService;
use App\Services\NumberGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function __construct(
        private readonly NumberGeneratorService $numberGenerator,
        private readonly AuditLogService $audit,
    ) {
    }

    public function create(Request $request): View
    {
        $medicalRecord = MedicalRecord::with('patient')->findOrFail($request->integer('medical_record_id'));
        $medications = Medication::where('is_active', true)->orderBy('name')->get();

        return view('pharmacy.prescriptions.create', compact('medicalRecord', 'medications'));
    }

    /**
     * Validasi stok dapat dimatikan lewat config('pharmacy.validate_stock') (Bagian 16).
     */
    public function store(StorePrescriptionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (config('pharmacy.validate_stock')) {
            $insufficient = [];
            $requestedQuantities = collect($validated['items'])
                ->groupBy('medication_id')
                ->map(fn ($items) => $items->sum('quantity'));

            foreach ($requestedQuantities as $medicationId => $quantity) {
                $medication = Medication::findOrFail($medicationId);
                if (! $medication->hasSufficientStock($quantity)) {
                    $insufficient[] = "{$medication->name} (stok tersisa: {$medication->stock})";
                }
            }

            if (! empty($insufficient)) {
                return back()->withInput()->withErrors([
                    'items' => 'Stok obat tidak mencukupi untuk: '.implode(', ', $insufficient),
                ]);
            }
        }

        $prescription = DB::transaction(function () use ($validated) {
            $medicalRecord = MedicalRecord::findOrFail($validated['medical_record_id']);

            $prescription = Prescription::create([
                'prescription_code' => $this->numberGenerator->generate('prescriptions', 'prescription_code', 'RSP'),
                'medical_record_id' => $medicalRecord->id,
                'patient_id' => $medicalRecord->patient_id,
                'doctor_id' => $medicalRecord->doctor_id,
                'status' => 'pending',
            ]);

            foreach ($validated['items'] as $item) {
                $prescription->items()->create($item);
            }

            return $prescription;
        });

        $this->audit->log('Created Prescription', 'prescriptions', $prescription->id);

        return redirect()->route('medical-records.show', $prescription->medical_record_id)
            ->with('status', 'Resep berhasil dibuat.');
    }

    /**
     * Serah-terima obat ke pasien: mengurangi stok secara atomic (Bagian 16).
     */
    public function dispense(Prescription $prescription): RedirectResponse
    {
        DB::transaction(function () use ($prescription) {
            $lockedPrescription = Prescription::query()
                ->lockForUpdate()
                ->findOrFail($prescription->id);

            if ($lockedPrescription->status !== 'pending') {
                throw ValidationException::withMessages([
                    'prescription' => 'Resep ini sudah diproses dan tidak dapat diserahkan kembali.',
                ]);
            }

            $items = $lockedPrescription->items()
                ->orderBy('medication_id')
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'prescription' => 'Resep tidak memiliki obat untuk diserahkan.',
                ]);
            }

            foreach ($items as $item) {
                $medication = Medication::lockForUpdate()->find($item->medication_id);
                if (! $medication || $medication->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'prescription' => 'Stok obat tidak mencukupi untuk menyerahkan resep ini.',
                    ]);
                }
                $medication->decrement('stock', $item->quantity);
            }

            $lockedPrescription->update(['status' => 'dispensed']);
        });

        $this->audit->log('Dispensed Prescription', 'prescriptions', $prescription->id);

        return back()->with('status', 'Resep berhasil diserahkan ke pasien, stok diperbarui.');
    }
}
