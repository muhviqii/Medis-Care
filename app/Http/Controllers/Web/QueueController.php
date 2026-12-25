<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Polyclinic;
use App\Models\Queue;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    /**
     * Dashboard antrean (Bagian 11): nomor saat ini, berikutnya, dan daftar menunggu per poli.
     */
    public function index(Request $request): View
    {
        $polyclinicId = $request->integer('polyclinic_id') ?: null;
        $polyclinics = Polyclinic::where('is_active', true)->orderBy('name')->get();

        $baseQuery = Queue::query()
            ->with(['appointment.patient', 'polyclinic'])
            ->whereDate('queue_date', now())
            ->when($polyclinicId, fn ($q) => $q->where('polyclinic_id', $polyclinicId));

        $current = (clone $baseQuery)->whereIn('status', ['called', 'in_service'])->latest('called_at')->first();
        $waiting = (clone $baseQuery)->where('status', 'waiting')->orderBy('queue_number')->get();
        $completedCount = (clone $baseQuery)->where('status', 'completed')->count();

        return view('queue.index', compact('polyclinics', 'polyclinicId', 'current', 'waiting', 'completedCount'));
    }

    public function call(Queue $queue): RedirectResponse
    {
        $queueId = $queue->id;
        DB::transaction(function () use ($queue) {
            Polyclinic::query()->lockForUpdate()->findOrFail($queue->polyclinic_id);
            $lockedQueue = Queue::query()->lockForUpdate()->findOrFail($queue->id);
            $this->ensureToday($lockedQueue);

            if ($lockedQueue->status !== 'waiting') {
                throw ValidationException::withMessages(['queue' => 'Hanya antrean yang menunggu yang dapat dipanggil.']);
            }

            $hasCurrentQueue = Queue::query()
                ->where('polyclinic_id', $lockedQueue->polyclinic_id)
                ->whereDate('queue_date', $lockedQueue->queue_date)
                ->whereIn('status', ['called', 'in_service'])
                ->lockForUpdate()
                ->exists();

            if ($hasCurrentQueue) {
                throw ValidationException::withMessages(['queue' => 'Selesaikan antrean yang sedang dilayani sebelum memanggil antrean berikutnya.']);
            }

            $appointment = $lockedQueue->appointment()->lockForUpdate()->firstOrFail();
            if (! in_array($appointment->status, ['registered', 'waiting'], true)) {
                throw ValidationException::withMessages(['queue' => 'Kunjungan ini tidak lagi berada dalam antrean yang dapat dipanggil.']);
            }

            $lockedQueue->update(['status' => 'called', 'called_at' => now()]);
            $appointment->update(['status' => 'called']);
        });

        $this->audit->log('Called Queue', 'queues', $queueId);

        return back()->with('status', "Memanggil antrean {$queue->queue_number}.");
    }

    public function skip(Queue $queue): RedirectResponse
    {
        DB::transaction(function () use ($queue) {
            $lockedQueue = Queue::query()->lockForUpdate()->findOrFail($queue->id);
            $this->ensureToday($lockedQueue);

            if ($lockedQueue->status !== 'waiting') {
                throw ValidationException::withMessages(['queue' => 'Hanya antrean yang menunggu yang dapat dilewati.']);
            }

            $lockedQueue->update(['status' => 'skipped']);
        });

        $this->audit->log('Skipped Queue', 'queues', $queue->id);

        return back()->with('status', "Antrean {$queue->queue_number} dilewati.");
    }

    public function recall(Queue $queue): RedirectResponse
    {
        DB::transaction(function () use ($queue) {
            $lockedQueue = Queue::query()->lockForUpdate()->findOrFail($queue->id);
            $this->ensureToday($lockedQueue);

            if ($lockedQueue->status !== 'called') {
                throw ValidationException::withMessages(['queue' => 'Hanya antrean yang sedang dipanggil yang dapat dipanggil ulang.']);
            }

            $lockedQueue->update(['called_at' => now()]);
        });

        $this->audit->log('Recalled Queue', 'queues', $queue->id);

        return back()->with('status', "Memanggil ulang antrean {$queue->queue_number}.");
    }

    public function complete(Queue $queue): RedirectResponse
    {
        DB::transaction(function () use ($queue) {
            $lockedQueue = Queue::query()->lockForUpdate()->findOrFail($queue->id);
            $this->ensureToday($lockedQueue);

            if ($lockedQueue->status !== 'in_service') {
                throw ValidationException::withMessages(['queue' => 'Pemeriksaan harus dimulai sebelum antrean dapat diselesaikan.']);
            }

            $appointment = $lockedQueue->appointment()->lockForUpdate()->firstOrFail();
            if ($appointment->status !== 'in_service') {
                throw ValidationException::withMessages(['queue' => 'Status kunjungan tidak sesuai dengan antrean yang sedang diperiksa.']);
            }

            $lockedQueue->update(['status' => 'completed', 'completed_at' => now()]);
            $appointment->update(['status' => 'completed']);
        });

        $this->audit->log('Completed Queue', 'queues', $queue->id);

        return back()->with('status', "Antrean {$queue->queue_number} selesai dilayani.");
    }

    private function ensureToday(Queue $queue): void
    {
        if (! $queue->queue_date->isToday()) {
            throw ValidationException::withMessages(['queue' => 'Aksi hanya tersedia untuk antrean hari ini.']);
        }
    }
}
