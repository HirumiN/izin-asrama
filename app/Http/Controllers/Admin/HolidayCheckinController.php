<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HolidayCheckin;
use App\Models\HolidayWindow;
use App\Models\Student;
use App\Notifications\HolidayCheckinRejected;
use App\Notifications\HolidayCheckinVerified;
use App\Services\WebPushService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HolidayCheckinController extends Controller
{
    public function index(Request $request)
    {
        $windows = HolidayWindow::query()->latest()->get();
        $activeWindow = HolidayWindow::active();
        $selectedWindowId = $request->integer('window_id') ?: ($activeWindow?->id ?? $windows->first()?->id);
        $selectedWindow = $selectedWindowId ? HolidayWindow::find($selectedWindowId) : null;

        $rows = collect();
        $stats = [
            'total' => 0,
            'di_asrama' => 0,
            'pending' => 0,
            'sudah_sampai' => 0,
        ];

        if ($selectedWindow) {
            $allStudents = Student::with('user')->get();
            $checkins = HolidayCheckin::query()
                ->with(['verifier'])
                ->where('holiday_window_id', $selectedWindow->id)
                ->get()
                ->keyBy('student_id');

            $allRows = $allStudents->map(function ($student) use ($checkins) {
                $checkin = $checkins->get($student->id);

                return (object) [
                    'student' => $student,
                    'checkin' => $checkin,
                    'status' => $checkin?->status ?? HolidayCheckin::STATUS_DI_ASRAMA,
                ];
            });

            $stats['total'] = $allStudents->count();
            $stats['di_asrama'] = $allRows->whereIn('status', [HolidayCheckin::STATUS_DI_ASRAMA, HolidayCheckin::STATUS_BERANGKAT])->count();
            $stats['pending'] = $allRows->where('status', HolidayCheckin::STATUS_PENDING)->count();
            $stats['sudah_sampai'] = $allRows->where('status', HolidayCheckin::STATUS_SUDAH_SAMPAI)->count();

            $filtered = $allRows;

            if ($request->filled('search')) {
                $search = mb_strtolower(trim((string) $request->search));
                $filtered = $filtered->filter(function ($row) use ($search) {
                    $name = mb_strtolower($row->student->user->name ?? '');
                    $nim = mb_strtolower((string) $row->student->nim);
                    $room = mb_strtolower((string) $row->student->dorm_room);

                    return str_contains($name, $search) || str_contains($nim, $search) || str_contains($room, $search);
                });
            }

            if ($request->filled('status')) {
                $statusFilter = $request->status;
                if ($statusFilter === HolidayCheckin::STATUS_DI_ASRAMA) {
                    $filtered = $filtered->whereIn('status', [HolidayCheckin::STATUS_DI_ASRAMA, HolidayCheckin::STATUS_BERANGKAT]);
                } else {
                    $filtered = $filtered->where('status', $statusFilter);
                }
            }

            $filtered = $filtered->sortBy(fn ($row) => $row->student->user->name ?? '')->values();

            $page = max(1, (int) $request->input('page', 1));
            $perPage = 10;
            $rows = new LengthAwarePaginator(
                $filtered->forPage($page, $perPage)->values(),
                $filtered->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }

        return view('admin.holiday-checkins.index', compact('windows', 'activeWindow', 'selectedWindow', 'rows', 'stats'));
    }

    public function storeWindow(Request $request)
    {
        $request->merge([
            'start_date' => $this->normalizeDateInput($request->input('start_date')),
            'end_date' => $this->normalizeDateInput($request->input('end_date')),
        ]);

        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.required' => 'Tanggal mulai libur wajib dipilih.',
            'end_date.required' => 'Tanggal selesai libur wajib dipilih.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        $overlap = HolidayWindow::query()
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();
        if ($overlap) {
            return back()->with('error', 'Periode libur bertabrakan dengan periode yang sudah ada. Periksa tanggal mulai/selesai.');
        }

        $name = 'Libur '.$start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y');

        HolidayWindow::create([
            'name' => $name,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'is_open' => false,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Periode lapor tiba berhasil dibuat.');
    }

    private function normalizeDateInput(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $value = trim($value);
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $value, $m)) {
            return $m[3].'-'.$m[2].'-'.$m[1];
        }

        return $value;
    }

    public function openWindow(HolidayWindow $holidayWindow)
    {
        HolidayWindow::query()->where('is_open', true)->update([
            'is_open' => false,
            'closed_at' => now(),
        ]);

        $holidayWindow->update([
            'is_open' => true,
            'opened_at' => now(),
            'closed_at' => null,
        ]);

        return back()->with('success', "Periode \"{$holidayWindow->name}\" dibuka. Mahasiswa sekarang bisa mengisi menu lapor tiba.");
    }

    public function closeWindow(HolidayWindow $holidayWindow)
    {
        $holidayWindow->update([
            'is_open' => false,
            'closed_at' => now(),
        ]);

        return back()->with('success', "Periode \"{$holidayWindow->name}\" ditutup. Mahasiswa yang masih perlu melapor tetap bisa mengirim bukti selama data check-in masih terbuka.");
    }

    public function destroyWindow(HolidayWindow $holidayWindow)
    {
        $disk = config('asrama.return_photo.disk', 'local');
        $holidayWindow->checkins()->whereNotNull('arrival_photo')->pluck('arrival_photo')->each(function ($path) use ($disk) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        });

        $name = $holidayWindow->name;
        $holidayWindow->delete();

        return redirect()->route('admin.holiday-checkins.index')->with('success', "Periode \"{$name}\" dihapus.");
    }

    public function verify(HolidayCheckin $holidayCheckin)
    {
        if ($holidayCheckin->status !== HolidayCheckin::STATUS_PENDING) {
            return back()->with('error', 'Hanya data berstatus pending yang bisa diverifikasi.');
        }

        $holidayCheckin->update([
            'status' => HolidayCheckin::STATUS_SUDAH_SAMPAI,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $this->notifyStudent($holidayCheckin, new HolidayCheckinVerified($holidayCheckin), [
            'title' => 'Bukti Lapor Tiba Diverifikasi',
            'body' => 'Bukti sampai rumah Anda sudah diverifikasi admin.',
            'url' => route('student.holiday-checkin.index'),
            'tag' => 'holiday-checkin-'.$holidayCheckin->id,
        ]);

        return back()->with('success', 'Bukti lapor tiba berhasil diverifikasi.');
    }

    public function reject(Request $request, HolidayCheckin $holidayCheckin)
    {
        if ($holidayCheckin->status !== HolidayCheckin::STATUS_PENDING) {
            return back()->with('error', 'Hanya data berstatus pending yang bisa ditolak.');
        }

        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        $note = isset($validated['admin_note']) ? trim((string) $validated['admin_note']) : null;
        $note = $note === '' ? null : $note;

        if ($holidayCheckin->arrival_photo) {
            $disk = config('asrama.return_photo.disk', 'local');
            if (Storage::disk($disk)->exists($holidayCheckin->arrival_photo)) {
                Storage::disk($disk)->delete($holidayCheckin->arrival_photo);
            }
        }

        $holidayCheckin->update([
            'status' => HolidayCheckin::STATUS_DI_ASRAMA,
            'admin_note' => $note,
            'arrival_photo' => null,
            'arrival_location' => null,
            'arrived_at' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        $this->notifyStudent($holidayCheckin, new HolidayCheckinRejected($holidayCheckin, $note), [
            'title' => 'Bukti Lapor Tiba Ditolak',
            'body' => $note ? 'Bukti ditolak: '.$note : 'Bukti sampai rumah Anda ditolak. Silakan kirim ulang.',
            'url' => route('student.holiday-checkin.index'),
            'tag' => 'holiday-checkin-'.$holidayCheckin->id,
        ]);

        return back()->with('success', 'Bukti ditolak. Mahasiswa diminta mengirim ulang.');
    }

    public function reset(HolidayCheckin $holidayCheckin)
    {
        if ($holidayCheckin->arrival_photo) {
            $disk = config('asrama.return_photo.disk', 'local');
            if (Storage::disk($disk)->exists($holidayCheckin->arrival_photo)) {
                Storage::disk($disk)->delete($holidayCheckin->arrival_photo);
            }
        }

        $holidayCheckin->update([
            'status' => HolidayCheckin::STATUS_DI_ASRAMA,
            'departed_at' => null,
            'arrival_photo' => null,
            'arrival_location' => null,
            'arrived_at' => null,
            'verified_by' => null,
            'verified_at' => null,
            'admin_note' => null,
        ]);

        return back()->with('success', 'Status check-in mahasiswa direset ke "Masih di Asrama".');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $windowId = $request->integer('window_id');
        $window = $windowId ? HolidayWindow::find($windowId) : (HolidayWindow::active() ?? HolidayWindow::query()->latest()->first());

        $fileName = 'rekap-lapor-tiba-'.now()->format('Ymd-His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($window) {
            $handle = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Periode', 'Nama', 'NIM', 'Kamar', 'Status', 'Berangkat', 'Lapor Sampai', 'Lokasi', 'Diverifikasi Pada', 'Catatan Admin']);

            if (! $window) {
                fclose($handle);
                return;
            }

            $checkins = HolidayCheckin::query()
                ->where('holiday_window_id', $window->id)
                ->get()
                ->keyBy('student_id');

            Student::with('user')->orderBy('id')->chunk(200, function ($students) use ($handle, $checkins, $window) {
                foreach ($students as $student) {
                    $c = $checkins->get($student->id);
                    $status = $c?->status ?? HolidayCheckin::STATUS_DI_ASRAMA;
                    if ($status === HolidayCheckin::STATUS_BERANGKAT) {
                        $status = HolidayCheckin::STATUS_DI_ASRAMA;
                    }
                    fputcsv($handle, [
                        $window->name,
                        $student->user->name ?? '-',
                        $student->nim,
                        $student->dorm_room,
                        $status,
                        optional($c?->departed_at)->format('Y-m-d H:i:s'),
                        optional($c?->arrived_at)->format('Y-m-d H:i:s'),
                        $c?->arrival_location,
                        optional($c?->verified_at)->format('Y-m-d H:i:s'),
                        $c?->admin_note,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function photo(HolidayCheckin $holidayCheckin)
    {
        if (! $holidayCheckin->arrival_photo) {
            abort(404);
        }

        $disk = config('asrama.return_photo.disk', 'local');
        if (! Storage::disk($disk)->exists($holidayCheckin->arrival_photo)) {
            abort(404);
        }

        return Storage::disk($disk)->response($holidayCheckin->arrival_photo);
    }

    private function notifyStudent(HolidayCheckin $holidayCheckin, object $notification, array $pushPayload): void
    {
        $holidayCheckin->loadMissing('student.user', 'window');
        $user = $holidayCheckin->student?->user;
        if (! $user) {
            return;
        }

        try {
            Notification::send($user, $notification);
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            app(WebPushService::class)->sendToUser($user, $pushPayload);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
