<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id', 'polyclinic_id', 'day_of_week', 'schedule_date',
        'start_time', 'end_time', 'room', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return ['schedule_date' => 'date'];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function polyclinic(): BelongsTo
    {
        return $this->belongsTo(Polyclinic::class);
    }

    /**
     * Deteksi bentrok jadwal untuk dokter yang sama pada tanggal & rentang waktu yang sama.
     */
    public function scopeConflicting(Builder $query, int $doctorId, string $date, string $start, string $end, ?int $ignoreId = null): Builder
    {
        return $query->where('doctor_id', $doctorId)
            ->whereDate('schedule_date', $date)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId));
    }
}
