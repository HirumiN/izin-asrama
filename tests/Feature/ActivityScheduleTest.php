<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_can_view_activity_forms_with_attendance_controls()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);

        $activity = Activity::create([
            'name' => 'Kegiatan Form',
            'date' => today()->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '20:00',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.activities.create'))
            ->assertOk()
            ->assertSee('Absensi Dibuka')
            ->assertSee('Tutup otomatis sesuai jadwal');

        $this->actingAs($admin)
            ->get(route('admin.activities.edit', $activity->id))
            ->assertOk()
            ->assertSee('Edit Kegiatan')
            ->assertSee('Absensi Ditutup');
    }

    public function test_admin_can_create_activity_with_custom_attendance_window()
    {
        Carbon::setTestNow('2026-12-12 09:00:00');

        $admin = User::factory()->create(['role' => 'pengelola']);

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), [
                'name' => 'Kerja Bakti',
                'date' => '2026-12-12',
                'start_time' => '19:00',
                'end_time' => '20:00',
                'open_at' => '2026-12-12T17:30',
                'close_at' => '2026-12-12T21:00',
                'auto_close' => '0',
                'description' => 'Kerja bakti bersama.',
            ])
            ->assertRedirect(route('admin.activities.index'));

        $this->assertDatabaseHas('activities', [
            'name' => 'Kerja Bakti',
            'open_at' => '2026-12-12 17:30:00',
            'close_at' => '2026-12-12 21:00:00',
            'auto_close' => false,
        ]);
    }

    public function test_close_time_must_be_after_open_time()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), [
                'name' => 'Jadwal Salah',
                'date' => today()->format('Y-m-d'),
                'start_time' => '19:00',
                'end_time' => '20:00',
                'open_at' => today()->format('Y-m-d').'T20:00',
                'close_at' => today()->format('Y-m-d').'T19:00',
                'auto_close' => '1',
            ])
            ->assertSessionHasErrors('close_at');

        $this->assertDatabaseCount('activities', 0);
    }

    public function test_student_attendance_follows_custom_window_not_activity_time()
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $student = $user->student()->create([
            'nim' => '100001',
            'dorm_room' => 'A-101',
        ]);

        $activity = Activity::create([
            'name' => 'Apel Pagi',
            'date' => today()->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '20:00',
            'open_at' => today()->setTime(10, 0),
            'close_at' => today()->setTime(12, 0),
            'auto_close' => true,
        ]);

        Carbon::setTestNow(today()->setTime(11, 0));

        $this->actingAs($user)
            ->post(route('student.activities.attendance', $activity->id))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('activity_attendances', [
            'activity_id' => $activity->id,
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);
    }

    public function test_student_cannot_attend_before_open_or_after_close()
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->student()->create([
            'nim' => '100002',
            'dorm_room' => 'A-102',
        ]);

        $activity = Activity::create([
            'name' => 'Apel Pagi',
            'date' => today()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'open_at' => today()->setTime(10, 0),
            'close_at' => today()->setTime(11, 0),
            'auto_close' => true,
        ]);

        Carbon::setTestNow(today()->setTime(9, 59));

        $this->actingAs($user)
            ->post(route('student.activities.attendance', $activity->id))
            ->assertSessionHas('error');

        Carbon::setTestNow(today()->setTime(11, 1));

        $this->actingAs($user)
            ->post(route('student.activities.attendance', $activity->id))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('activity_attendances', [
            'activity_id' => $activity->id,
        ]);
    }

    public function test_admin_can_manually_open_and_close_attendance()
    {
        Carbon::setTestNow(today()->setTime(9, 0));

        $admin = User::factory()->create(['role' => 'pengelola']);
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->student()->create([
            'nim' => '100003',
            'dorm_room' => 'A-103',
        ]);

        $activity = Activity::create([
            'name' => 'Kegiatan Manual',
            'date' => today()->addDay()->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '20:00',
            'open_at' => today()->addDay()->setTime(19, 0),
            'close_at' => today()->addDay()->setTime(20, 0),
            'auto_close' => true,
        ]);

        $this->assertFalse($activity->isAttendanceOpen());

        $this->actingAs($admin)
            ->post(route('admin.activities.open', $activity->id))
            ->assertRedirect();

        $activity->refresh();

        $this->assertTrue($activity->isAttendanceOpen());
        $this->assertNull($activity->closed_at);

        $this->actingAs($user)
            ->post(route('student.activities.attendance', $activity->id))
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post(route('admin.activities.close', $activity->id))
            ->assertRedirect();

        $activity->refresh();

        $this->assertNotNull($activity->closed_at);
        $this->assertFalse($activity->isAttendanceOpen());
    }

    public function test_disabling_auto_close_keeps_attendance_open_until_manual_close()
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->student()->create([
            'nim' => '100004',
            'dorm_room' => 'A-104',
        ]);

        $activity = Activity::create([
            'name' => 'Kegiatan Tanpa Auto Close',
            'date' => today()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'open_at' => today()->setTime(10, 0),
            'close_at' => today()->setTime(11, 0),
            'auto_close' => false,
        ]);

        Carbon::setTestNow(today()->setTime(12, 0));

        $this->assertTrue($activity->isAttendanceOpen());

        $this->actingAs($user)
            ->post(route('student.activities.attendance', $activity->id))
            ->assertSessionHas('success');
    }

    public function test_manually_opened_activity_is_visible_on_student_pages()
    {
        Carbon::setTestNow(today()->setTime(10, 0));

        $user = User::factory()->create(['role' => 'mahasiswa']);
        $user->student()->create([
            'nim' => '100005',
            'dorm_room' => 'A-105',
        ]);

        Activity::create([
            'name' => 'Kegiatan Manual Kemarin',
            'date' => today()->subDay()->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '20:00',
            'open_at' => now(),
            'close_at' => now()->addHours(2),
            'auto_close' => true,
        ]);

        $this->actingAs($user)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Kegiatan Manual Kemarin');

        $this->actingAs($user)
            ->get(route('student.activities.index'))
            ->assertOk()
            ->assertSee('Kegiatan Manual Kemarin')
            ->assertSee('Absen Sekarang');
    }

    public function test_admin_can_update_attendance_window()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);

        $activity = Activity::create([
            'name' => 'Kegiatan Awal',
            'date' => today()->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '20:00',
            'open_at' => today()->setTime(19, 0),
            'close_at' => today()->setTime(20, 0),
            'auto_close' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.activities.update', $activity->id), [
                'name' => 'Kegiatan Diperbarui',
                'date' => today()->format('Y-m-d'),
                'start_time' => '18:00',
                'end_time' => '21:00',
                'open_at' => today()->format('Y-m-d').'T17:00',
                'close_at' => today()->format('Y-m-d').'T21:30',
                'auto_close' => '0',
            ])
            ->assertRedirect(route('admin.activities.index'));

        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'name' => 'Kegiatan Diperbarui',
            'open_at' => today()->format('Y-m-d').' 17:00:00',
            'close_at' => today()->format('Y-m-d').' 21:30:00',
            'auto_close' => false,
        ]);
    }
}
