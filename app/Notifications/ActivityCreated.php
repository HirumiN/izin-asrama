<?php

namespace App\Notifications;

use App\Models\Activity;
use Illuminate\Notifications\Notification;

class ActivityCreated extends Notification
{
    public function __construct(public Activity $activity) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $date = $this->activity->date->translatedFormat('d F Y');
        $start = substr($this->activity->start_time, 0, 5);
        $end = substr($this->activity->end_time, 0, 5);
        $window = $this->activity->attendanceWindowLabel();

        return [
            'activity_id' => $this->activity->id,
            'activity_name' => $this->activity->name,
            'activity_date' => $this->activity->date->toDateString(),
            'start_time' => $start,
            'end_time' => $end,
            'open_at' => $this->activity->attendanceOpensAt()->toIso8601String(),
            'close_at' => $this->activity->attendanceClosesAt()->toIso8601String(),
            'auto_close' => $this->activity->auto_close,
            'description' => $this->activity->description,
            'title' => 'Kegiatan Baru: '.$this->activity->name,
            'message' => "Kegiatan \"{$this->activity->name}\" dijadwalkan {$date} pukul {$start}–{$end} WIB. Absensi: {$window}. Jangan lupa absen!",
        ];
    }
}
