<?php

namespace App\Support;

final class StatusLabel
{
    private const LABELS = [
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'on_leave' => 'Cuti',
        'available' => 'Tersedia',
        'occupied' => 'Terisi',
        'cleaning' => 'Dibersihkan',
        'maintenance' => 'Pemeliharaan',
        'registered' => 'Terdaftar',
        'waiting' => 'Menunggu',
        'called' => 'Dipanggil',
        'in_service' => 'Dilayani',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'skipped' => 'Dilewati',
        'admitted' => 'Dirawat',
        'discharged' => 'Pulang',
        'requested' => 'Menunggu',
        'processing' => 'Diproses',
        'paid' => 'Lunas',
        'partial' => 'Dibayar sebagian',
        'unpaid' => 'Belum lunas',
        'pending' => 'Menunggu',
        'success' => 'Berhasil',
        'failed' => 'Gagal',
        'dispensed' => 'Diserahkan',
        'holiday' => 'Libur',
    ];

    public static function for(?string $status): string
    {
        if ($status === null || trim($status) === '') {
            return '—';
        }

        return self::LABELS[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}
