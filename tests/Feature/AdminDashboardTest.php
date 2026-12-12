<?php

namespace Tests\Feature;

use App\Models\Permit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_all_permit_sections()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);
        $studentUser = User::factory()->create(['name' => 'Mahasiswa Uji', 'role' => 'mahasiswa']);
        $student = $studentUser->student()->create(['nim' => 'NIM999', 'dorm_room' => 'A-401']);

        Permit::create([
            'student_id' => $student->id,
            'type' => 'pesiar',
            'destination' => 'Toko Buku',
            'start_time' => Carbon::now(),
            'status' => 'pending',
        ]);

        Permit::create([
            'student_id' => $student->id,
            'type' => 'bermalam_biasa',
            'destination' => 'Rumah',
            'reason' => 'Keluarga',
            'start_time' => Carbon::now(),
            'status' => 'pending',
        ]);

        Permit::create([
            'student_id' => $student->id,
            'type' => 'pesiar',
            'destination' => 'Kafe',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addHour(),
            'status' => 'approved',
        ]);

        Permit::create([
            'student_id' => $student->id,
            'type' => 'pesiar',
            'destination' => 'Perpustakaan',
            'start_time' => Carbon::now()->subDay(),
            'end_time' => Carbon::now()->subDay()->addHours(2),
            'actual_return_time' => Carbon::now()->subDay()->addHour(),
            'return_photo' => 'return_photos/example.jpg',
            'return_location' => 'Lat: -8.096776, Lng: 112.179115',
            'status' => 'returned_on_time',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Pengajuan Masuk');
        $response->assertSee('Mahasiswa Sedang Keluar');
        $response->assertSee('Riwayat');
        $response->assertSee('Lihat Bukti');
    }
}
