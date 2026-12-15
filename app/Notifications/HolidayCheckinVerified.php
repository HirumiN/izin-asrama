<?php

namespace App\Notifications;

use App\Models\HolidayCheckin;
use Illuminate\Notifications\Notification;

class HolidayCheckinVerified extends Notification
{
    public function __construct(public HolidayCheckin $checkin) {}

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
        $windowName = $this->checkin->window?->name ?? 'Lapor Tiba';

        return [
            'holiday_checkin_id' => $this->checkin->id,
            'holiday_window_id' => $this->checkin->holiday_window_id,
            'title' => 'Bukti Lapor Tiba Diverifikasi',
            'message' => "Bukti sampai rumah Anda untuk periode \"{$windowName}\" telah diverifikasi admin.",
            'url' => route('student.holiday-checkin.index'),
        ];
    }
}
