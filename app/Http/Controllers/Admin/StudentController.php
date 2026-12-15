<?php

namespace App\Http\Controllers\Admin;

use App\Exports\StudentsExport;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function exportCsv(Request $request)
    {
        $filename = 'data_mahasiswa_'.now()->format('Y-m-d_H-i-s').'.csv';
        $csvData = Excel::raw(new StudentsExport($request), \Maatwebsite\Excel\Excel::CSV);

        return response($csvData, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'nim' => 'required|string|max:50|unique:students',
            'dorm_room' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
        ], [
            'email.unique' => 'Alamat email sudah digunakan.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'password.min' => 'Kata sandi minimal harus 6 karakter.',
        ]);

        // Gunakan transaksi database agar konsisten
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password), // bcrypt or Hash::make
                'role' => 'mahasiswa',
            ]);

            $user->student()->create([
                'nim' => $request->nim,
                'dorm_room' => $request->dorm_room,
                'phone' => $request->phone,
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Akun mahasiswa baru berhasil dibuat.');
    }

    public function edit(Student $student)
    {
        $student->load('user');

        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $student->load('user');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'nim' => ['required', 'string', 'max:50', Rule::unique('students', 'nim')->ignore($student->id)],
            'dorm_room' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
        ], [
            'email.unique' => 'Alamat email sudah digunakan.',
            'nim.unique' => 'NIM sudah terdaftar.',
        ]);

        DB::transaction(function () use ($student, $validated) {
            $student->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $student->update([
                'nim' => $validated['nim'],
                'dorm_room' => $validated['dorm_room'],
                'phone' => $validated['phone'] ?? null,
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', "Biodata mahasiswa {$student->user->name} berhasil diperbarui.");
    }

    public function index(Request $request)
    {
        $query = Student::with('user');

        // Filter pencarian: hanya nama atau NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where(['nim' => $search])
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQ) use ($search) {
                        $userQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status akun
        if ($request->filled('status')) {
            $query->where(['is_suspended' => $request->status === 'ditangguhkan']);
        }

        // Filter terdaftar sejak
        if ($request->filled('registered_since')) {
            $query->whereDate('created_at', '>=', $request->registered_since);
        }

        // Sorting
        $sort = $request->input('sort', 'terbaru');
        $sortMap = [
            'az' => ['join' => true, 'column' => 'name', 'dir' => 'asc'],
            'za' => ['join' => true, 'column' => 'name', 'dir' => 'desc'],
            'terlama' => ['join' => false, 'column' => 'created_at', 'dir' => 'asc'],
            'terbaru' => ['join' => false, 'column' => 'created_at', 'dir' => 'desc'],
        ];

        $sortConfig = $sortMap[$sort] ?? $sortMap['terbaru'];

        if ($sortConfig['join']) {
            $query->join('users', function ($join) {
                $join->on('students.user_id', '=', 'users.id');
            })
                ->orderByRaw("users.{$sortConfig['column']} {$sortConfig['dir']}")
                ->select('students.*');
        } else {
            $query->orderByRaw("students.{$sortConfig['column']} {$sortConfig['dir']}");
        }

        $students = $query->paginate(10)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    /**
     * Menangguhkan status akun mahasiswa.
     */
    public function suspend(Request $request, Student $student)
    {
        if ($student->isSuspended()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Akun mahasiswa ini sudah ditangguhkan.'], 422);
            }

            return back()->with('error', 'Akun mahasiswa ini sudah ditangguhkan.');
        }

        $student->is_suspended = true;
        $student->suspended_at = now();
        $student->save();

        if ($request->ajax()) {
            return response()->json(['success' => "Akun {$student->user->name} berhasil ditangguhkan."]);
        }

        return back()->with('success', "Akun {$student->user->name} berhasil ditangguhkan. Mahasiswa tidak dapat mengajukan izin untuk sementara.");
    }

    /**
     * Mencabut status penangguhan mahasiswa.
     */
    public function liftSuspension(Request $request, Student $student)
    {
        if (! $student->isSuspended()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Mahasiswa ini tidak sedang dalam status ditangguhkan.'], 422);
            }

            return back()->with('error', 'Mahasiswa ini tidak sedang dalam status ditangguhkan.');
        }

        $student->is_suspended = false;
        $student->suspended_at = null;
        $student->save();

        if ($request->ajax()) {
            return response()->json(['success' => "Penangguhan untuk {$student->user->name} berhasil dicabut."]);
        }

        return back()->with('success', "Penangguhan untuk {$student->user->name} berhasil dicabut. Mahasiswa kini dapat mengajukan izin kembali.");
    }

    /**
     * Mereset password akun mahasiswa menjadi NIM.
     */
    public function resetPassword(Student $student)
    {
        $student->user->update([
            'password' => Hash::make($student->nim),
        ]);

        return back()->with('success', "Password untuk {$student->user->name} (NIM: {$student->nim}) berhasil di-reset menjadi NIM ({$student->nim}).");
    }

    /**
     * Menghapus data mahasiswa secara permanen beserta semua riwayatnya.
     */
    public function destroy(Student $student)
    {
        $name = $student->user->name;

        // Menggunakan transaksi database agar konsisten
        DB::transaction(function () use ($student) {
            // Hapus user yang akan otomatis cascade delete student dan relasi lainnya
            $student->user->delete();
        });

        return redirect()->route('admin.students.index')->with('success', "Data mahasiswa {$name} beserta seluruh riwayat absensi dan izinnya berhasil dihapus secara permanen.");
    }

    /**
     * Menghapus data mahasiswa terpilih secara masal beserta seluruh riwayatnya.
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ], [
            'student_ids.required' => 'Pilihlah minimal satu data mahasiswa untuk dihapus.',
        ]);

        $count = 0;
        DB::transaction(function () use ($request, &$count) {
            $students = Student::with('user')->whereIn('id', $request->student_ids)->get();
            foreach ($students as $student) {
                if ($student->user) {
                    $student->user->delete();
                    $count++;
                }
            }
        });

        return redirect()->route('admin.students.index')
            ->with('success', "Berhasil menghapus {$count} data mahasiswa beserta seluruh riwayatnya secara permanen.");
    }
}
