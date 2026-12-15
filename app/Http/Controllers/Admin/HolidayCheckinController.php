<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HolidayCheckin;
use App\Models\HolidayWindow;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
            'berangkat' => 0,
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
            $stats['di_asrama'] = $allRows->where('status', HolidayCheckin::STATUS_DI_ASRAMA)->count();
            $stats['berangkat'] = $allRows->where('status', HolidayCheckin::STATUS_BERANGKAT)->count();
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
                $filtered = $filtered->where('status', $request->status);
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
        $name = 'Libur '.$start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y');

        HolidayWindow::create([
            'name' => $name,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'is_open' => false,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Periode pulang liburan berhasil dibuat.');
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

        return back()->with('success', "Periode \"{$holidayWindow->name}\" dibuka. Mahasiswa sekarang bisa mengisi menu pulang liburan.");
    }

    public function closeWindow(HolidayWindow $holidayWindow)
    {
        $holidayWindow->update([
            'is_open' => false,
            'closed_at' => now(),
        ]);

        return back()->with('success', "Periode \"{$holidayWindow->name}\" ditutup.");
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

        return back()->with('success', 'Bukti pulang liburan berhasil diverifikasi.');
    }

    public function reject(Request $request, HolidayCheckin $holidayCheckin)
    {
        if ($holidayCheckin->status !== HolidayCheckin::STATUS_PENDING) {
            return back()->with('error', 'Hanya data berstatus pending yang bisa ditolak.');
        }

        if ($holidayCheckin->arrival_photo) {
            $disk = config('asrama.return_photo.disk', 'local');
            if (Storage::disk($disk)->exists($holidayCheckin->arrival_photo)) {
                Storage::disk($disk)->delete($holidayCheckin->arrival_photo);
            }
        }

        $holidayCheckin->update([
            'status' => HolidayCheckin::STATUS_BERANGKAT,
            'admin_note' => $request->input('admin_note'),
            'arrival_photo' => null,
            'arrival_location' => null,
            'arrived_at' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        return back()->with('success', 'Bukti ditolak. Mahasiswa diminta mengirim ulang.');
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
}
