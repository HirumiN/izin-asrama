<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PermitsExport;
use App\Http\Controllers\Controller;
use App\Models\Permit;
use App\Services\WebPushService;
use Carbon\Carbon;
use Carbon\Constants\UnitValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class PermitController extends Controller
{
    public function index(Request $request)
    {
        // Pengajuan Masuk (Pending) - dipisah per jenis izin
        $pendingPesiar = Permit::with('student.user')
            ->where('status', 'pending')
            ->where('type', 'pesiar')
            ->orderBy('created_at', 'asc')
            ->paginate(10, ['*'], 'pending_pesiar_page')
            ->withQueryString();

        $pendingBermalam = Permit::with('student.user')
            ->where('status', 'pending')
            ->whereIn('type', ['bermalam_biasa', 'bermalam_urgensi'])
            ->orderBy('created_at', 'asc')
            ->paginate(10, ['*'], 'pending_bermalam_page')
            ->withQueryString();

        $pendingPermitsCount = Permit::where('status', 'pending')->count();

        // Mahasiswa Sedang Keluar (Approved / Aktif) - dipisah per jenis izin
        $activePesiar = Permit::with('student.user')
            ->where('status', 'approved')
            ->where('type', 'pesiar')
            ->orderBy('end_time', 'asc')
            ->paginate(10, ['*'], 'active_pesiar_page')
            ->withQueryString();

        $activeBermalam = Permit::with('student.user')
            ->where('status', 'approved')
            ->whereIn('type', ['bermalam_biasa', 'bermalam_urgensi'])
            ->orderBy('end_time', 'asc')
            ->paginate(10, ['*'], 'active_bermalam_page')
            ->withQueryString();

        $activePermitsCount = Permit::where('status', 'approved')->count();

        // Riwayat Semua Izin dengan Filter Pencarian
        $query = Permit::with(['student.user', 'actionBy'])
            ->whereIn('status', ['rejected', 'returned_on_time', 'returned_late']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', fn ($q) => $q
                ->where('nim', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($uq) => $uq
                    ->where('name', 'like', "%{$search}%")
                )
            );
        }

        if ($request->filled('date')) {
            $query->whereDate('start_time', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $historyPermits = $query
            ->orderBy('updated_at', 'desc')
            ->paginate(10, ['*'], 'history_page')
            ->withQueryString();

        return view('admin.dashboard', compact(
            'pendingPesiar',
            'pendingBermalam',
            'pendingPermitsCount',
            'activePesiar',
            'activeBermalam',
            'activePermitsCount',
            'historyPermits'
        ));
    }

    public function approve(Request $request, Permit $permit)
    {
        $approved = DB::transaction(function () use ($request, $permit) {
            $lockedPermit = Permit::whereKey($permit->getKey())->lockForUpdate()->first();

            if (! $lockedPermit || $lockedPermit->status !== 'pending') {
                return false;
            }

            $this->applyPermitDecision(
                $lockedPermit,
                'approved',
                $request->input('admin_note'),
                $request->input('custom_return_time') ?: $request->input('custom_return_date')
            );

            return true;
        });

        if (! $approved) {
            return back()->with('error', 'Status pengajuan tidak valid untuk disetujui.');
        }

        $permit->load('student.user');
        $user = $permit->student?->user;
        if ($user) {
            try {
                app(WebPushService::class)->sendToUser($user, [
                    'title' => 'Izin Disetujui',
                    'body' => 'Pengajuan izin Anda telah disetujui.',
                    'url' => route('student.dashboard'),
                    'tag' => 'permit-'.$permit->id,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Pengajuan izin berhasil disetujui.');
    }

    public function reject(Request $request, Permit $permit)
    {
        $rejected = DB::transaction(function () use ($request, $permit) {
            $lockedPermit = Permit::whereKey($permit->getKey())->lockForUpdate()->first();

            if (! $lockedPermit || $lockedPermit->status !== 'pending') {
                return false;
            }

            $this->applyPermitDecision($lockedPermit, 'rejected', $request->input('admin_note'));

            return true;
        });

        if (! $rejected) {
            return back()->with('error', 'Status pengajuan tidak valid untuk ditolak.');
        }

        $permit->load('student.user');
        $user = $permit->student?->user;
        if ($user) {
            try {
                app(WebPushService::class)->sendToUser($user, [
                    'title' => 'Izin Ditolak',
                    'body' => 'Pengajuan izin Anda ditolak. Cek catatan admin di dashboard.',
                    'url' => route('student.dashboard'),
                    'tag' => 'permit-'.$permit->id,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Pengajuan izin telah ditolak.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'permit_ids' => 'required|array',
            'permit_ids.*' => 'exists:permits,id',
            'action' => 'required|in:approve,reject,delete',
        ], [
            'permit_ids.required' => 'Pilihlah minimal satu pengajuan izin.',
            'action.required' => 'Pilihlah aksi masal yang ingin dilakukan.',
        ]);

        $action = $request->action;

        $count = DB::transaction(function () use ($request, $action) {
            if ($action === 'delete') {
                return Permit::whereIn('id', $request->permit_ids)->delete();
            }

            $newStatus = $action === 'approve' ? 'approved' : 'rejected';

            // Kunci baris yang akan diproses agar dua pengelola tidak memproses izin yang sama.
            $permits = Permit::whereIn('id', $request->permit_ids)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            foreach ($permits as $permit) {
                $this->applyPermitDecision(
                    $permit,
                    $newStatus,
                    null,
                    $request->input('custom_return_time') ?: $request->input('custom_return_date')
                );
            }

            return $permits->count();
        });

        $message = match ($action) {
            'delete' => "Berhasil menghapus {$count} data izin.",
            'approve' => "Berhasil menyetujui {$count} pengajuan izin.",
            default => "Berhasil menolak {$count} pengajuan izin.",
        };

        return redirect()->route('admin.dashboard')->with('success', $message);
    }

    public function markReturned(Permit $permit)
    {
        $result = DB::transaction(function () use ($permit) {
            $lockedPermit = Permit::whereKey($permit->getKey())->lockForUpdate()->first();

            if (! $lockedPermit || $lockedPermit->status !== 'approved') {
                return null;
            }

            $now = Carbon::now();
            $endTime = Carbon::parse($lockedPermit->end_time);
            $isLate = $now->greaterThan($endTime);

            $lockedPermit->actual_return_time = $now;
            $lockedPermit->status = $isLate ? 'returned_late' : 'returned_on_time';
            $lockedPermit->lateness_duration = $isLate ? (int) $endTime->diffInMinutes($now) : 0;
            $lockedPermit->save();

            if ($isLate) {
                $student = $lockedPermit->student()->lockForUpdate()->first();

                if ($student) {
                    $student->is_suspended = true;
                    $student->suspended_at = $now;
                    $student->save();
                }
            }

            return [
                'late' => $isLate,
                'minutes' => $lockedPermit->lateness_duration,
            ];
        });

        if ($result === null) {
            return back()->with('error', 'Mahasiswa tidak sedang dalam status izin keluar.');
        }

        $message = $result['late']
            ? "Lapor kembali berhasil. Mahasiswa terlambat selama {$result['minutes']} menit dan telah ditangguhkan."
            : 'Lapor kembali berhasil. Mahasiswa kembali tepat waktu.';

        return redirect()->route('admin.dashboard')->with('success', $message);
    }

    /**
     * Menyajikan foto bukti kepulangan dari disk privat khusus pengelola.
     */
    public function returnPhoto(Permit $permit)
    {
        abort_unless($permit->return_photo, 404);

        $disk = Storage::disk(config('asrama.return_photo.disk', 'local'));

        abort_unless($disk->exists($permit->return_photo), 404);

        return $disk->response($permit->return_photo);
    }

    public function exportCsv(Request $request)
    {
        $filename = 'riwayat_izin_'.now()->format('Y-m-d_H-i-s').'.csv';
        $csvData = Excel::raw(new PermitsExport($request), ExcelFormat::CSV);

        return response($csvData, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    // -------------------------------------------------------------------------
    // Private Helpers
    // -------------------------------------------------------------------------

    /**
     * Terapkan keputusan (setuju/tolak) pada permit dan simpan ke database.
     * Batas waktu (end_time) selalu dihitung ulang saat persetujuan.
     */
    private function applyPermitDecision(Permit $permit, string $status, ?string $adminNote = null, ?string $customReturnTime = null): void
    {
        $permit->status = $status;
        $permit->action_by = Auth::id();
        $permit->action_at = Carbon::now();
        $permit->admin_note = $adminNote;

        if ($status === 'approved') {
            $permit->end_time = $this->resolveReturnTime($permit, $customReturnTime);
        }

        $permit->save();
    }

    /**
     * Hitung batas kembali final berdasarkan jenis izin, waktu keluar, dan
     * (opsional) jam/tanggal kustom dari pengelola.
     */
    private function resolveReturnTime(Permit $permit, ?string $customReturnTime): Carbon
    {
        if ($permit->type === 'pesiar') {
            if ($customReturnTime) {
                return $this->parseCustomReturnTime($customReturnTime, $permit->start_time->copy());
            }

            return $permit->start_time->copy()
                ->setTimeFromTimeString(config('asrama.pesiar.max_return_time', '22:00'));
        }

        if ($customReturnTime) {
            $base = $permit->end_time?->copy() ?? $permit->start_time->copy()->addDay();

            return $this->parseCustomReturnTime($customReturnTime, $base);
        }

        $returnTime = config('asrama.bermalam.return_time', '06:30');

        if ($permit->type === 'bermalam_biasa') {
            $end = $permit->start_time->copy()
                ->next(UnitValue::MONDAY)
                ->setTimeFromTimeString($returnTime);

            // Jika pengelola baru menyetujui setelah Senin yang dimaksud,
            // jangan langsung menandai mahasiswa terlambat.
            if ($end->lessThanOrEqualTo(Carbon::now())) {
                $end = Carbon::now()->next(UnitValue::MONDAY)->setTimeFromTimeString($returnTime);
            }

            return $end;
        }

        $base = $permit->end_time?->copy() ?? $permit->start_time->copy()->addDay();

        return $base->setTimeFromTimeString($returnTime);
    }

    /**
     * Mendukung input kustom berupa jam (HH:MM), tanggal (YYYY-MM-DD),
     * atau tanggal+waktu lengkap.
     */
    private function parseCustomReturnTime(string $value, Carbon $fallback): Carbon
    {
        $value = trim($value);

        if ($value === '') {
            return $fallback;
        }

        if (preg_match('/^\d{2}:\d{2}$/', $value)) {
            return $fallback->copy()->setTimeFromTimeString($value);
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return Carbon::parse($value)
                ->setTimeFromTimeString(config('asrama.bermalam.return_time', '06:30'));
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
