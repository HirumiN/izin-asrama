<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\Constants\UnitValue;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_id',
    'type',
    'destination',
    'reason',
    'start_time',
    'end_time',
    'status',
    'actual_return_time',
    'lateness_duration',
    'action_by',
    'action_at',
    'return_photo',
    'return_location',
    'admin_note',
])]
class Permit extends Model
{
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'actual_return_time' => 'datetime',
            'action_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function actionBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }

    /**
     * Perkiraan batas kembali yang ditampilkan sebelum izin disetujui.
     * Nilai final tetap dihitung ulang saat pengelola menyetujui izin.
     */
    public function plannedEndTime(): ?Carbon
    {
        if ($this->end_time) {
            return $this->end_time;
        }

        if ($this->type === 'bermalam_biasa' && $this->start_time) {
            return $this->start_time->copy()
                ->next(UnitValue::MONDAY)
                ->setTimeFromTimeString(config('asrama.bermalam.return_time', '06:30'));
        }

        return null;
    }
}
