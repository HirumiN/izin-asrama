<?php

namespace Tests\Feature;

use App\Models\Permit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReturnPhotoAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_return_photo_is_only_accessible_to_pengelola()
    {
        Storage::fake(config('asrama.return_photo.disk', 'local'));

        $pengelola = User::factory()->create(['role' => 'pengelola']);
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);
        $student = $studentUser->student()->create(['nim' => 'NIM888', 'dorm_room' => 'A-301']);

        $photoPath = 'return_photos/test-proof.png';
        Storage::disk(config('asrama.return_photo.disk', 'local'))->put($photoPath, 'fake-binary');

        $permit = Permit::create([
            'student_id' => $student->id,
            'type' => 'pesiar',
            'destination' => 'Toko',
            'start_time' => Carbon::now()->subHours(2),
            'end_time' => Carbon::now()->addHours(2),
            'status' => 'returned_on_time',
            'return_photo' => $photoPath,
        ]);

        $this->actingAs($pengelola)
            ->get(route('admin.permits.return-photo', $permit))
            ->assertOk();

        $this->actingAs($studentUser)
            ->get(route('admin.permits.return-photo', $permit))
            ->assertForbidden();
    }
}
