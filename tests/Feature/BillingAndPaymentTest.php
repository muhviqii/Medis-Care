<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $roleSlug): User
    {
        $user = $this->createUserWithRole($roleSlug);
        $this->actingAs($user);

        return $user;
    }

    public function test_payment_cannot_exceed_remaining_balance(): void
    {
        $this->actingAsRole('petugas_administrasi');
        $invoice = Invoice::factory()->create(['grand_total' => 100000, 'paid_amount' => 0, 'status' => 'unpaid']);

        $response = $this->post("/invoices/{$invoice->id}/payments", [
            'amount' => 150000,
            'method' => 'cash',
        ]);

        $response->assertSessionHasErrors('amount');
        $this->assertEquals(0, $invoice->fresh()->paid_amount);
    }

    public function test_full_payment_marks_invoice_as_paid(): void
    {
        $this->actingAsRole('petugas_administrasi');
        $invoice = Invoice::factory()->create(['grand_total' => 100000, 'paid_amount' => 0, 'status' => 'unpaid']);

        $this->post("/invoices/{$invoice->id}/payments", [
            'amount' => 100000,
            'method' => 'cash',
        ]);

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);
        $this->assertEquals(100000, $invoice->paid_amount);
    }

    public function test_partial_payment_marks_invoice_as_partial(): void
    {
        $this->actingAsRole('petugas_administrasi');
        $invoice = Invoice::factory()->create(['grand_total' => 100000, 'paid_amount' => 0, 'status' => 'unpaid']);

        $this->post("/invoices/{$invoice->id}/payments", [
            'amount' => 40000,
            'method' => 'transfer',
        ]);

        $invoice->refresh();
        $this->assertEquals('partial', $invoice->status);
        $this->assertEquals(40000, $invoice->paid_amount);
    }

    public function test_no_sensitive_card_data_columns_exist_on_payments_table(): void
    {
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('payments');

        $this->assertNotContains('card_number', $columns);
        $this->assertNotContains('cvv', $columns);
    }

    public function test_outpatient_invoice_requires_a_completed_visit_and_cannot_change_after_payment(): void
    {
        $this->actingAsRole('petugas_administrasi');
        $appointment = Appointment::factory()->create(['status' => 'registered']);

        $this->post(route('invoices.generate-from-appointment', $appointment))
            ->assertSessionHasErrors('appointment');
        $this->assertDatabaseCount('invoices', 0);

        $appointment->update(['status' => 'completed']);
        $record = MedicalRecord::factory()->create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
        ]);
        $record->actions()->create(['action_name' => 'Konsultasi', 'cost' => 100000]);

        $this->post(route('invoices.generate-from-appointment', $appointment))
            ->assertSessionHasNoErrors();

        $invoice = Invoice::query()->where('appointment_id', $appointment->id)->firstOrFail();
        $this->assertSame(100000.0, (float) $invoice->grand_total);
        $this->assertSame('unpaid', $invoice->status);

        $this->post(route('invoices.generate-from-appointment', $appointment))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('invoice_items', 1);

        $this->post(route('payments.store', $invoice), [
            'amount' => 50000,
            'method' => 'cash',
        ])->assertSessionHasNoErrors();

        $this->post(route('invoices.generate-from-appointment', $appointment))
            ->assertSessionHasErrors('invoice');
        $this->assertDatabaseCount('invoice_items', 1);
        $this->assertSame(50000.0, (float) $invoice->fresh()->paid_amount);
    }

    public function test_inpatient_invoice_requires_a_discharged_admission(): void
    {
        $this->actingAsRole('petugas_administrasi');
        $admission = Admission::factory()->create(['status' => 'admitted']);

        $this->post(route('invoices.generate-from-admission', $admission))
            ->assertSessionHasErrors('admission');
        $this->assertDatabaseCount('invoices', 0);

        $admission->update([
            'status' => 'discharged',
            'discharge_date' => now(),
        ]);

        $this->post(route('invoices.generate-from-admission', $admission))
            ->assertSessionHasNoErrors();

        $invoice = Invoice::query()->where('admission_id', $admission->id)->firstOrFail();
        $this->assertSame('inpatient', $invoice->service_type);
        $this->assertSame(1, $invoice->items()->where('item_type', 'room')->count());
    }
}
