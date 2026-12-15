<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\HolidayCheckin;
use App\Models\HolidayWindow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HolidayCheckinController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $window = HolidayWindow::query()->latest()->first();
        $checkin = null;

        if ($window && $student) {
            $checkin = HolidayCheckin::query()
                ->where('holiday_window_id', $window->id)
                ->where('student_id', $student->id)
                ->first();
        }

        return view('student.holiday-checkin.index', compact('student', 'window', 'checkin'));
    }

    public function depart(Request $request)
    {
        $student = Auth::user()->student;
        $window = HolidayWindow::active();

        if (! $student) {
            return back()->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        if (! $window) {
            return back()->with('error', 'Menu pulang liburan belum dibuka oleh admin.');
        }

        $checkin = HolidayCheckin::firstOrCreate(
            ['holiday_window_id' => $window->id, 'student_id' => $student->id],
            ['status' => HolidayCheckin::STATUS_DI_ASRAMA]
        );

        if ($checkin->status !== HolidayCheckin::STATUS_DI_ASRAMA) {
            return back()->with('error', 'Status keberangkatan sudah tercatat.');
        }

        $checkin->update([
            'status' => HolidayCheckin::STATUS_BERANGKAT,
            'departed_at' => now(),
        ]);

        return back()->with('success', 'Status berhasil diperbarui: Anda tercatat berangkat pulang.');
    }

    public function arrive(Request $request)
    {
        $student = Auth::user()->student;
        $window = HolidayWindow::active();

        if (! $student) {
            return back()->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        if (! $window) {
            return back()->with('error', 'Menu pulang liburan belum dibuka oleh admin.');
        }

        $checkin = HolidayCheckin::query()
            ->where('holiday_window_id', $window->id)
            ->where('student_id', $student->id)
            ->first();

        if (! $checkin || $checkin->status !== HolidayCheckin::STATUS_BERANGKAT) {
            return back()->with('error', 'Anda harus menekan "Berangkat" terlebih dahulu sebelum upload bukti sampai rumah.');
        }

        $request->validate([
            'arrival_photo' => 'required|string|max:'.(int) config('asrama.return_photo.max_base64_length'),
            'arrival_location' => 'required|string|max:500',
        ], [
            'arrival_photo.required' => 'Foto bukti sampai rumah wajib diambil.',
            'arrival_photo.max' => 'Ukuran foto terlalu besar. Silakan ambil ulang.',
            'arrival_location.required' => 'Lokasi GPS wajib diizinkan.',
        ]);

        $location = $request->input('arrival_location');
        if (! preg_match('/Lat:\s*([-\d.]+),\s*Lng:\s*([-\d.]+)/i', $location)) {
            return back()->with('error', 'Koordinat GPS tidak valid. Aktifkan GPS dan coba lagi.');
        }

        $photoData = (string) $request->input('arrival_photo');
        if (! preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/i', $photoData)) {
            return back()->with('error', 'Format foto tidak valid. Gunakan gambar JPG, PNG, atau WEBP.');
        }

        $photoData = preg_replace('/^data:image\/\w+;base64,/i', '', $photoData);
        $photoData = str_replace(' ', '+', $photoData);
        $imageBinary = base64_decode($photoData, true);

        if ($imageBinary === false || $imageBinary === '') {
            return back()->with('error', 'Format foto tidak valid.');
        }

        if (strlen($imageBinary) > (int) config('asrama.return_photo.max_bytes')) {
            return back()->with('error', 'Ukuran foto melebihi batas maksimum. Silakan ambil ulang foto.');
        }

        $imageInfo = @getimagesizefromstring($imageBinary);
        if ($imageInfo === false) {
            return back()->with('error', 'Berkas foto tidak dikenali sebagai gambar yang valid.');
        }

        $extension = match ($imageInfo[2]) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => null,
        };

        if ($extension === null) {
            return back()->with('error', 'Tipe gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.');
        }

        $disk = config('asrama.return_photo.disk', 'local');
        $fileName = 'holiday_checkins/'.$checkin->id.'_'.now()->timestamp.'_'.bin2hex(random_bytes(4)).'.'.$extension;
        Storage::disk($disk)->put($fileName, $imageBinary);

        $checkin->update([
            'status' => HolidayCheckin::STATUS_PENDING,
            'arrival_photo' => $fileName,
            'arrival_location' => $location,
            'arrived_at' => now(),
        ]);

        return back()->with('success', 'Bukti sampai rumah berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function photo(HolidayCheckin $holidayCheckin)
    {
        $student = Auth::user()->student;
        if (! $student || $holidayCheckin->student_id !== $student->id) {
            abort(403);
        }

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
