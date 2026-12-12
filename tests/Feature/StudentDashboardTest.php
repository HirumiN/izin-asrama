<?php

namespace Tests\Feature;

use App\Models\Permit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_renders_pending_bermalam_biasa()
    {
        $user = User::factory()->create(['name' => 'Mahasiswa Dashboard', 'role' => 'mahasiswa']);
        $student = $user->student()->create(['nim' => 'NIM1000', 'dorm_room' => 'A-501']);

        Permit::create([
            'student_id' => $student->id,
            'type' => 'bermalam_biasa',
            'destination' => 'Rumah',
            'reason' => 'Keluarga',
            'start_time' => Carbon::now()->next('friday'),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertSee('Menunggu Persetujuan');
        $response->assertSee('Rencana Kembali');
    }
}
