<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\HolidayCheckinController as AdminHolidayCheckinController;
use App\Http\Controllers\Admin\PermitController as AdminPermitController;
use App\Http\Controllers\Admin\PrayerMonitoringController as AdminPrayerMonitoringController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicInfoController;
use App\Http\Controllers\Student\HolidayCheckinController as StudentHolidayCheckinController;
use App\Http\Controllers\Student\NotificationController as StudentNotificationController;
use App\Http\Controllers\Student\PasswordController as StudentPasswordController;
use App\Http\Controllers\Student\PermitController as StudentPermitController;
use App\Http\Controllers\Student\PrayerController as StudentPrayerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Throttle: max 10 percobaan login per menit per IP untuk cegah brute-force
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Publik (dibatasi agar NIM tidak bisa dienumerasi secara masif)
Route::get('/info-mahasiswa', [PublicInfoController::class, 'index'])
    ->middleware('throttle:30,1')
    ->name('public.student-info');

// Group Rute Mahasiswa (Grup Auth & Role Mahasiswa)
Route::middleware(['auth', 'role:mahasiswa'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentPermitController::class, 'index'])->name('dashboard');
    Route::post('/permits', [StudentPermitController::class, 'store'])->name('permits.store');
    Route::post('/permits/{permit}/return', [StudentPermitController::class, 'reportReturn'])->name('permits.return');
    Route::get('/permits/latest-status', [StudentPermitController::class, 'latestStatus'])->name('permits.latest-status');

    // Rute Notifikasi Mahasiswa
    Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [StudentNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/open', [StudentNotificationController::class, 'open'])->name('notifications.open');
    Route::get('/notifications/vapid-public-key', [StudentNotificationController::class, 'vapidPublicKey'])->name('notifications.vapid-public-key');
    Route::post('/notifications/subscribe', [StudentNotificationController::class, 'subscribe'])->name('notifications.subscribe');
    Route::post('/notifications/unsubscribe', [StudentNotificationController::class, 'unsubscribe'])->name('notifications.unsubscribe');

    // Rute Absen Shalat
    Route::get('/sholat', [StudentPrayerController::class, 'index'])->name('sholat.index');
    Route::post('/sholat', [StudentPrayerController::class, 'store'])->name('sholat.store');

    // Rute Absen Kegiatan Kustom Mandiri
    Route::get('/activities', [StudentPermitController::class, 'activityIndex'])->name('activities.index');
    Route::post('/activities/{activity}/attendance', [StudentPermitController::class, 'storeActivityAttendance'])->name('activities.attendance');

    // Rute Lapor Tiba (Bukti Sudah Sampai Tujuan)
    Route::get('/holiday-checkin', [StudentHolidayCheckinController::class, 'index'])->name('holiday-checkin.index');
    Route::post('/holiday-checkin/arrive', [StudentHolidayCheckinController::class, 'arrive'])->middleware('throttle:10,1')->name('holiday-checkin.arrive');
    Route::get('/holiday-checkin/{holidayCheckin}/photo', [StudentHolidayCheckinController::class, 'photo'])->name('holiday-checkin.photo');

    // Rute Ganti Password
    Route::get('/password', [StudentPasswordController::class, 'edit'])->name('password.edit');
    Route::post('/password', [StudentPasswordController::class, 'update'])->name('password.update');
});

// Group Rute Pengelola/Admin (Grup Auth & Role Pengelola)
Route::middleware(['auth', 'role:pengelola'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminPermitController::class, 'index'])->name('dashboard');
    Route::post('/permits/{permit}/approve', [AdminPermitController::class, 'approve'])->name('permits.approve');
    Route::post('/permits/{permit}/reject', [AdminPermitController::class, 'reject'])->name('permits.reject');
    Route::post('/permits/{permit}/return', [AdminPermitController::class, 'markReturned'])->name('permits.return');
    Route::get('/permits/{permit}/return-photo', [AdminPermitController::class, 'returnPhoto'])->name('permits.return-photo');
    Route::post('/permits/bulk', [AdminPermitController::class, 'bulkAction'])->name('permits.bulk');
    Route::get('/students', [AdminStudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [AdminStudentController::class, 'create'])->name('students.create');
    Route::post('/students', [AdminStudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}/edit', [AdminStudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [AdminStudentController::class, 'update'])->name('students.update');
    Route::post('/students/{student}/suspend', [AdminStudentController::class, 'suspend'])->name('students.suspend');
    Route::post('/students/{student}/lift-suspension', [AdminStudentController::class, 'liftSuspension'])->name('students.liftSuspension');
    Route::post('/students/{student}/reset-password', [AdminStudentController::class, 'resetPassword'])->name('students.resetPassword');
    Route::post('/students/bulk-delete', [AdminStudentController::class, 'bulkDestroy'])->name('students.bulk-delete');
    Route::delete('/students/{student}', [AdminStudentController::class, 'destroy'])->name('students.destroy');

    // Rute Monitoring Absen Shalat
    Route::get('/sholat', [AdminPrayerMonitoringController::class, 'index'])->name('sholat.index');
    Route::post('/sholat/bulk-delete', [AdminPrayerMonitoringController::class, 'bulkDelete'])->name('sholat.bulk-delete');

    // Rute Kegiatan Kustom (Custom Absen)
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::post('/activities/{activity}/open', [ActivityController::class, 'open'])->name('activities.open');
    Route::post('/activities/{activity}/close', [ActivityController::class, 'close'])->name('activities.close');
    Route::post('/activities/bulk-delete', [ActivityController::class, 'bulkDelete'])->name('activities.bulk-delete');
    // Monitoring kehadiran (read-only) — mahasiswa absen mandiri dari akun masing-masing
    Route::get('/activities/{activity}/attendance', [ActivityController::class, 'showAttendance'])->name('activities.attendance.show');

    // Rute Lapor Tiba (Bukti Sampai Rumah)
    Route::get('/holiday-checkins', [AdminHolidayCheckinController::class, 'index'])->name('holiday-checkins.index');
    Route::get('/holiday-checkins/export-csv', [AdminHolidayCheckinController::class, 'exportCsv'])->name('holiday-checkins.export-csv');
    Route::post('/holiday-checkins/windows', [AdminHolidayCheckinController::class, 'storeWindow'])->name('holiday-checkins.windows.store');
    Route::post('/holiday-checkins/windows/{holidayWindow}/open', [AdminHolidayCheckinController::class, 'openWindow'])->name('holiday-checkins.windows.open');
    Route::post('/holiday-checkins/windows/{holidayWindow}/close', [AdminHolidayCheckinController::class, 'closeWindow'])->name('holiday-checkins.windows.close');
    Route::delete('/holiday-checkins/windows/{holidayWindow}', [AdminHolidayCheckinController::class, 'destroyWindow'])->name('holiday-checkins.windows.destroy');
    Route::post('/holiday-checkins/{holidayCheckin}/verify', [AdminHolidayCheckinController::class, 'verify'])->name('holiday-checkins.verify');
    Route::post('/holiday-checkins/{holidayCheckin}/reject', [AdminHolidayCheckinController::class, 'reject'])->name('holiday-checkins.reject');
    Route::post('/holiday-checkins/{holidayCheckin}/reset', [AdminHolidayCheckinController::class, 'reset'])->name('holiday-checkins.reset');
    Route::get('/holiday-checkins/{holidayCheckin}/photo', [AdminHolidayCheckinController::class, 'photo'])->name('holiday-checkins.photo');

    // Rute Export CSV
    Route::get('/permits/export-csv', [AdminPermitController::class, 'exportCsv'])->name('permits.export-csv');
    Route::get('/students/export-csv', [AdminStudentController::class, 'exportCsv'])->name('students.export-csv');
    Route::get('/sholat/export-csv', [AdminPrayerMonitoringController::class, 'exportCsv'])->name('sholat.export-csv');
    Route::get('/activities/export-csv', [ActivityController::class, 'exportCsv'])->name('activities.export-csv');
    Route::get('/activities/{activity}/attendance/export-csv', [ActivityController::class, 'exportAttendanceCsv'])->name('activities.attendance.export-csv');

    // Rute Pengaturan Profil Admin
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
});
