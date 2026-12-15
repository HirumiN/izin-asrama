<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'holiday_window_id',
    'student_id',
    'status',
    'departed_at',
    'arrival_photo',
    'arrival_location',
    'arrived_at',
    'verified_by',
    'verified_at',
    'admin_note',
])]
class HolidayCheckin extends Model
{
    public const STATUS_DI_ASRAMA = 'di_asrama';

    public const STATUS_PENDING = 'pending';

    public const STATUS_SUDAH_SAMPAI = 'sudah_sampai';

    // Legacy status (dipertahankan untuk kompatibilitas data lama)
    public const STATUS_BERANGKAT = 'berangkat';

    protected function casts(): array
    {
        return [
            'departed_at' => 'datetime',
            'arrived_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function window(): BelongsTo
    {
        return $this->belongsTo(HolidayWindow::class, 'holiday_window_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DI_ASRAMA, self::STATUS_BERANGKAT => 'Masih di Asrama',
            self::STATUS_PENDING => 'Pending Verifikasi',
            self::STATUS_SUDAH_SAMPAI => 'Sudah Sampai',
            default => ucfirst((string) $this->status),
        };
    }
}
