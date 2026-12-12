<?php

namespace Tests\Feature;

use App\Models\Permit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_info_page_hides_destination_and_exact_times()
    {
        $user = User::factory()->create(['name' => 'Budi Santoso', 'role' => 'mahasiswa']);
        $student = $user->student()->create(['nim' => 'NIM777', 'dorm_room' => 'A-201']);

        Permit::create([
            'student_id' => $student->id,
            'type' => 'pesiar',
            'destination' => 'Rumah Sakit Rahasia',
            'start_time' => Carbon::parse('2026-09-01 10:15:00'),
            'end_time' => Carbon::parse('2026-09-01 22:00:00'),
            'status' => 'returned_on_time',
            'actual_return_time' => Carbon::parse('2026-09-01 20:45:00'),
        ]);

        $response = $this->get(route('public.student-info', ['nim' => 'NIM777']));

        $response->assertOk();
        $response->assertSee('Budi S');
        $response->assertDontSee('Rumah Sakit Rahasia');
        $response->assertDontSee('10:15');
        $response->assertDontSee('20:45');
        $response->assertSee('01/09/2026');
    }
}
