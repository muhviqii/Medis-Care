<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StorePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    /**
     * Dummy payment gateway untuk prototype (Bagian 20). TIDAK menyimpan data kartu
     * pembayaran sensitif apa pun — hanya metode & nomor referensi.
     */
    public function store(StorePaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($invoice, $validated) {
            $lockedInvoice = Invoice::query()
                ->lockForUpdate()
                ->findOrFail($invoice->id);
            $amount = (float) $validated['amount'];
            $remainingBalance = $lockedInvoice->remainingBalance();

            if ($remainingBalance <= 0 || $amount > $remainingBalance) {
                throw ValidationException::withMessages([
                    'amount' => 'Pembayaran melebihi sisa tagihan atau invoice sudah lunas.',
                ]);
            }

            Payment::create([
                'payment_code' => 'PAY-'.now()->year.'-'.Str::upper(Str::random(8)),
                'invoice_id' => $lockedInvoice->id,
                'amount' => $amount,
                'method' => $validated['method'],
                'reference_number' => $validated['reference_number'] ?? 'DUMMY-'.Str::upper(Str::random(8)),
                'status' => 'success',
                'processed_by' => Auth::id(),
            ]);

            $newPaidAmount = (float) $lockedInvoice->paid_amount + $amount;
            $lockedInvoice->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newPaidAmount >= (float) $lockedInvoice->grand_total ? 'paid' : 'partial',
            ]);
        });

        $this->audit->log('Processed Payment', 'invoices', $invoice->id);

        return redirect()->route('invoices.show', $invoice)->with('status', 'Pembayaran berhasil diproses.');
    }
}
