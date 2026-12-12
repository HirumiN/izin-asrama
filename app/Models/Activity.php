<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'date', 'start_time', 'end_time', 'open_at', 'close_at', 'closed_at', 'auto_close', 'description'])]
class Activity extends Model
{
    protected $attributes = [
        'auto_close' => true,
    ];

    protected $casts = [
        'date' => 'date',
        'open_at' => 'datetime',
        'close_at' => 'datetime',
        'closed_at' => 'datetime',
        'auto_close' => 'boolean',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(ActivityAttendance::class);
    }

    /**
     * Waktu absensi mulai dibuka. Jika tidak diatur, gunakan tanggal + jam mulai kegiatan.
     */
    public function attendanceOpensAt(): Carbon
    {
        if ($this->open_at) {
            return $this->open_at->copy();
        }

        return $this->date->copy()->setTimeFromTimeString($this->start_time);
    }

    /**
     * Waktu absensi berakhir. Jika tidak diatur, gunakan tanggal + jam selesai kegiatan.
     */
    public function attendanceClosesAt(): Carbon
    {
        if ($this->close_at) {
            return $this->close_at->copy();
        }

        return $this->date->copy()->setTimeFromTimeString($this->end_time);
    }

    public function isManuallyClosed(): bool
    {
        return $this->closed_at !== null;
    }

    public function isAttendanceOpen(?Carbon $now = null): bool
    {
        $now ??= now();

        if ($this->isManuallyClosed()) {
            return false;
        }

        if ($now->lessThan($this->attendanceOpensAt())) {
            return false;
        }

        // Jika auto-close dimatikan, absensi tetap terbuka sampai pengelola menutupnya.
        if (! $this->auto_close) {
            return true;
        }

        return $now->lessThanOrEqualTo($this->attendanceClosesAt());
    }

    public function isAttendanceUpcoming(?Carbon $now = null): bool
    {
        $now ??= now();

        return ! $this->isManuallyClosed()
            && $now->lessThan($this->attendanceOpensAt());
    }

    public function isAttendanceClosed(?Carbon $now = null): bool
    {
        $now ??= now();

        if ($this->isManuallyClosed()) {
            return true;
        }

        return $this->auto_close
            && $now->greaterThan($this->attendanceClosesAt());
    }

    public function attendanceStatus(?Carbon $now = null): string
    {
        if ($this->isAttendanceOpen($now)) {
            return 'open';
        }

        if ($this->isAttendanceUpcoming($now)) {
            return 'upcoming';
        }

        return 'closed';
    }

    public function attendanceWindowLabel(): string
    {
        $open = $this->attendanceOpensAt();

        if (! $this->auto_close) {
            return $open->translatedFormat('d M H:i').' WIB – sampai ditutup manual';
        }

        $close = $this->attendanceClosesAt();

        if ($open->isSameDay($close)) {
            return $open->format('H:i').' – '.$close->format('H:i').' WIB';
        }

        return $open->translatedFormat('d M H:i').' – '.$close->translatedFormat('d M H:i').' WIB';
    }

    /**
     * Kegiatan yang relevan ditampilkan ke mahasiswa: kegiatan hari ini,
     * atau kegiatan lain yang sedang dibuka secara manual.
     */
    public function scopeAvailableForAttendance(Builder $query): Builder
    {
        $now = now();

        return $query->where(function (Builder $query) use ($now) {
            $query->whereDate('date', today())
                ->orWhere(function (Builder $query) use ($now) {
                    $query->whereNull('closed_at')
                        ->whereNotNull('open_at')
                        ->where('open_at', '<=', $now)
                        ->where(function (Builder $query) use ($now) {
                            $query->where('auto_close', false)
                                ->orWhere('close_at', '>=', $now);
                        });
                });
        });
    }
}
