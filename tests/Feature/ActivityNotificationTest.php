<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use App\Notifications\ActivityCreated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ActivityNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_activity_notifies_all_students_only()
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'pengelola']);

        $student1 = User::factory()->create(['role' => 'mahasiswa']);
        $student1->student()->create(['nim' => 'NIM2001', 'dorm_room' => 'B-101']);

        $student2 = User::factory()->create(['role' => 'mahasiswa']);
        $student2->student()->create(['nim' => 'NIM2002', 'dorm_room' => 'B-102']);

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), $this->activityPayload())
            ->assertRedirect(route('admin.activities.index'));

        Notification::assertSentTo([$student1, $student2], ActivityCreated::class);
        Notification::assertNotSentTo($admin, ActivityCreated::class);
    }

    public function test_student_receives_notification_and_can_open_it()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);
        $student = $studentUser->student()->create(['nim' => 'NIM2003', 'dorm_room' => 'B-103']);

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), $this->activityPayload())
            ->assertRedirect(route('admin.activities.index'));

        $activity = Activity::firstOrFail();
        $notification = $studentUser->notifications()->firstOrFail();

        $this->assertNull($notification->read_at);

        $this->actingAs($studentUser)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Kegiatan Baru: Apel Malam Minggu')
            ->assertSee('Jangan lupa absen');

        $this->actingAs($studentUser)
            ->get(route('student.notifications.index'))
            ->assertOk()
            ->assertSee('Kegiatan Baru: Apel Malam Minggu')
            ->assertSee('Baru');

        $this->actingAs($studentUser)
            ->post(route('student.notifications.open', $notification->id))
            ->assertRedirect(route('student.activities.index').'#activity-'.$activity->id);

        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertSame(0, $studentUser->unreadNotifications()->count());
    }

    public function test_student_cannot_open_another_students_notification()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);

        $student1 = User::factory()->create(['role' => 'mahasiswa']);
        $student1->student()->create(['nim' => 'NIM2004', 'dorm_room' => 'B-104']);

        $student2 = User::factory()->create(['role' => 'mahasiswa']);
        $student2->student()->create(['nim' => 'NIM2005', 'dorm_room' => 'B-105']);

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), $this->activityPayload())
            ->assertRedirect(route('admin.activities.index'));

        $notification = $student1->notifications()->firstOrFail();

        $this->actingAs($student2)
            ->post(route('student.notifications.open', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_student_can_mark_all_notifications_as_read()
    {
        $admin = User::factory()->create(['role' => 'pengelola']);
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);
        $studentUser->student()->create(['nim' => 'NIM2006', 'dorm_room' => 'B-106']);

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), $this->activityPayload())
            ->assertRedirect(route('admin.activities.index'));

        $this->actingAs($admin)
            ->post(route('admin.activities.store'), $this->activityPayload(['name' => 'Kerja Bakti']))
            ->assertRedirect(route('admin.activities.index'));

        $this->assertSame(2, $studentUser->unreadNotifications()->count());

        $this->actingAs($studentUser)
            ->post(route('student.notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $studentUser->unreadNotifications()->count());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function activityPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Apel Malam Minggu',
            'date' => today()->format('Y-m-d'),
            'start_time' => '19:00',
            'end_time' => '20:00',
            'description' => 'Apel wajib berkala.',
        ], $overrides);
    }
}
