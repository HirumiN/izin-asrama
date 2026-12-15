<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ActivitiesExport;
use App\Exports\ActivityAttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Student;
use App\Models\User;
use App\Notifications\ActivityCreated;
use App\Services\WebPushService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ActivityController extends Controller
{
    public function exportCsv()
    {
        $filename = 'daftar_kegiatan_'.now()->format('Y-m-d_H-i-s').'.csv';
        $csvData = Excel::raw(new ActivitiesExport, \Maatwebsite\Excel\Excel::CSV);

        return response($csvData, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function exportAttendanceCsv(Activity $activity)
    {
        $filename = 'absensi_'.Str::slug($activity->name).'_'.now()->format('Y-m-d_H-i-s').'.csv';
        $csvData = Excel::raw(new ActivityAttendanceExport($activity), \Maatwebsite\Excel\Excel::CSV);

        return response($csvData, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function index()
    {
        $activities = Activity::orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalStudents = Student::count();

        return view('admin.activities.index', compact('activities', 'totalStudents'));
    }

    /**
     * Tampilkan form pembuatan kegiatan baru.
     */
    public function create()
    {
        return view('admin.activities.create');
    }

    /**
     * Tampilkan form edit kegiatan.
     */
    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    /**
     * Simpan kegiatan baru ke database.
     */
    public function store(Request $request)
    {
        $activity = Activity::create($this->validatedData($request));

        // Kirim notifikasi in-app + web push ke seluruh mahasiswa.
        $push = app(WebPushService::class);
        $payload = [
            'title' => 'Kegiatan Baru: '.$activity->name,
            'body' => "Kegiatan \"{$activity->name}\" telah dijadwalkan. Cek detail dan jangan lupa absen.",
            'url' => route('student.activities.index'),
            'tag' => 'activity-'.$activity->id,
        ];

        User::where('role', 'mahasiswa')->chunkById(200, function ($students) use ($activity, $push, $payload) {
            Notification::send($students, new ActivityCreated($activity));
            foreach ($students as $studentUser) {
                try {
                    $push->sendToUser($studentUser, $payload);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan baru berhasil dibuat dan notifikasi telah dikirim ke mahasiswa.');
    }

    /**
     * Perbarui jadwal kegiatan dan kontrol absensinya.
     */
    public function update(Request $request, Activity $activity)
    {
        $activity->update($this->validatedData($request));

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    /**
     * Buka absensi sekarang, lebih awal dari jadwal bila perlu.
     */
    public function open(Activity $activity): RedirectResponse
    {
        $activity->update([
            'open_at' => now(),
            'closed_at' => null,
            // Jika jadwal tutup sudah lewat, jangan biarkan auto-close langsung menutupnya.
            'auto_close' => $activity->auto_close
                && $activity->attendanceClosesAt()->isFuture(),
        ]);

        return back()->with('success', 'Absensi kegiatan berhasil dibuka.');
    }

    /**
     * Tutup absensi sekarang, lebih awal dari jadwal bila perlu.
     */
    public function close(Activity $activity): RedirectResponse
    {
        $activity->update(['closed_at' => now()]);

        return back()->with('success', 'Absensi kegiatan berhasil ditutup.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'open_at' => 'nullable|date',
            'close_at' => 'nullable|date',
            'auto_close' => 'nullable|boolean',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama kegiatan wajib diisi.',
            'date.required' => 'Tanggal kegiatan wajib diisi.',
            'start_time.required' => 'Jam mulai kegiatan wajib diisi.',
            'start_time.date_format' => 'Format jam mulai harus HH:MM.',
            'end_time.required' => 'Jam selesai kegiatan wajib diisi.',
            'end_time.date_format' => 'Format jam selesai harus HH:MM.',
            'end_time.after' => 'Jam selesai kegiatan harus setelah jam mulai.',
            'open_at.date' => 'Waktu buka absensi tidak valid.',
            'close_at.date' => 'Waktu tutup absensi tidak valid.',
        ]);

        $openAt = ! empty($validated['open_at'])
            ? Carbon::parse($validated['open_at'])
            : Carbon::parse($validated['date'].' '.$validated['start_time']);

        $closeAt = ! empty($validated['close_at'])
            ? Carbon::parse($validated['close_at'])
            : Carbon::parse($validated['date'].' '.$validated['end_time']);

        if ($closeAt->lessThanOrEqualTo($openAt)) {
            throw ValidationException::withMessages([
                'close_at' => 'Waktu tutup absensi harus setelah waktu buka.',
            ]);
        }

        $validated['open_at'] = $openAt;
        $validated['close_at'] = $closeAt;
        $validated['auto_close'] = $request->has('auto_close')
            ? $request->boolean('auto_close')
            : true;

        return $validated;
    }

    /**
     * Tampilkan halaman monitoring absensi kehadiran kegiatan (read-only).
     * Mahasiswa melakukan absen mandiri dari akun masing-masing.
     */
    public function showAttendance(Activity $activity)
    {
        // Ambil semua mahasiswa beserta akun user-nya
        $students = Student::with('user')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->orderBy('users.name', 'asc')
            ->select('students.*')
            ->get();

        // Ambil absensi yang sudah tercatat, di-index per student_id
        $attendances = $activity->attendances->keyBy('student_id');

        // Hitung statistik ringkasan
        $stats = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'alpa' => $attendances->where('status', 'alpa')->count(),
        ];
        // Mahasiswa yang belum absen sama sekali dihitung sebagai alpa
        $stats['belum_absen'] = $students->count() - $attendances->count();
        $stats['total'] = $students->count();

        return view('admin.activities.attendance', compact('activity', 'students', 'attendances', 'stats'));
    }

    /**
     * Menghapus beberapa kegiatan beserta seluruh riwayat absensinya secara masal.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'activity_ids' => 'required|array',
            'activity_ids.*' => 'exists:activities,id',
        ], [
            'activity_ids.required' => 'Pilihlah minimal satu kegiatan untuk dihapus.',
        ]);

        $count = Activity::whereIn('id', $request->activity_ids)->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', "Berhasil menghapus {$count} kegiatan asrama beserta seluruh riwayat absensinya.");
    }
}
