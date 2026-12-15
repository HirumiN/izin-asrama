<?php

namespace Tests\Feature;

use App\Models\HolidayCheckin;
use App\Models\HolidayWindow;
use App\Models\User;
use App\Notifications\HolidayCheckinRejected;
use App\Notifications\HolidayCheckinVerified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HolidayCheckinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake(config('asrama.return_photo.disk', 'local'));
    }

    private function validPhotoDataUri(): string
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return 'data:image/png;base64,'.base64_encode($png);
    }

    private function makeStudent(string $name = 'Budi', string $nim = 'NIM001'): array
    {
        $user = User::factory()->create(['name' => $name, 'role' => 'mahasiswa']);
        $student = $user->student()->create(['nim' => $nim, 'dorm_room' => 'A-101']);

        return [$user, $student];
    }

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'pengelola']);
    }

    public function test_admin_can_create_open_and_close_window(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.holiday-checkins.windows.store'), [
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-31',
        ])->assertRedirect();

        $window = HolidayWindow::first();
        $this->assertNotNull($window);
        $this->assertFalse($window->is_open);
        $this->assertSame('2026-12-20', $window->start_date->toDateString());

        $this->actingAs($admin)->post(route('admin.holiday-checkins.windows.open', $window))->assertRedirect();
        $this->assertTrue($window->fresh()->is_open);

        $this->actingAs($admin)->post(route('admin.holiday-checkins.windows.close', $window))->assertRedirect();
        $this->assertFalse($window->fresh()->is_open);
    }

    public function test_student_can_submit_arrival_directly_when_window_open(): void
    {
        [$user, $student] = $this->makeStudent();
        $window = HolidayWindow::create([
            'name' => 'Libur Test',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-31',
            'is_open' => true,
            'opened_at' => now(),
        ]);

        $this->actingAs($user)->post(route('student.holiday-checkin.arrive'), [
            'arrival_photo' => $this->validPhotoDataUri(),
            'arrival_location' => 'Lat: -6.200000, Lng: 106.816666 (Jakarta)',
        ])->assertRedirect()->assertSessionHas('success');

        $checkin = HolidayCheckin::where('student_id', $student->id)->where('holiday_window_id', $window->id)->first();
        $this->assertNotNull($checkin);
        $this->assertSame(HolidayCheckin::STATUS_PENDING, $checkin->status);
        $this->assertNotNull($checkin->arrival_photo);
        $this->assertNotNull($checkin->arrived_at);
        Storage::disk(config('asrama.return_photo.disk', 'local'))->assertExists($checkin->arrival_photo);
    }

    public function test_student_cannot_submit_when_window_closed_and_no_existing_checkin(): void
    {
        [$user, $student] = $this->makeStudent();
        HolidayWindow::create([
            'name' => 'Libur Tutup',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-31',
            'is_open' => false,
        ]);

        $this->actingAs($user)->post(route('student.holiday-checkin.arrive'), [
            'arrival_photo' => $this->validPhotoDataUri(),
            'arrival_location' => 'Lat: -6.200000, Lng: 106.816666',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertDatabaseCount('holiday_checkins', 0);
    }

    public function test_student_can_resubmit_when_window_closed_but_checkin_exists(): void
    {
        [$user, $student] = $this->makeStudent();
        $window = HolidayWindow::create([
            'name' => 'Libur Tutup',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-31',
            'is_open' => false,
        ]);
        $checkin = HolidayCheckin::create([
            'holiday_window_id' => $window->id,
            'student_id' => $student->id,
            'status' => HolidayCheckin::STATUS_DI_ASRAMA,
            'admin_note' => 'Foto blur',
        ]);

        $this->actingAs($user)->post(route('student.holiday-checkin.arrive'), [
            'arrival_photo' => $this->validPhotoDataUri(),
            'arrival_location' => 'Lat: -6.200000, Lng: 106.816666 (Jakarta)',
        ])->assertRedirect()->assertSessionHas('success');

        $checkin->refresh();
        $this->assertSame(HolidayCheckin::STATUS_PENDING, $checkin->status);
        $this->assertNull($checkin->admin_note);
    }

    public function test_arrive_rejects_invalid_gps(): void
    {
        [$user, $student] = $this->makeStudent();
        HolidayWindow::create(['name' => 'Libur', 'is_open' => true, 'opened_at' => now()]);

        $this->actingAs($user)->post(route('student.holiday-checkin.arrive'), [
            'arrival_photo' => $this->validPhotoDataUri(),
            'arrival_location' => 'somewhere',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertDatabaseMissing('holiday_checkins', ['student_id' => $student->id, 'status' => HolidayCheckin::STATUS_PENDING]);
    }

    public function test_admin_can_verify_and_notify_student(): void
    {
        Notification::fake();

        [$user, $student] = $this->makeStudent();
        $admin = $this->makeAdmin();
        $window = HolidayWindow::create(['name' => 'Libur', 'is_open' => true, 'opened_at' => now()]);
        $checkin = HolidayCheckin::create([
            'holiday_window_id' => $window->id,
            'student_id' => $student->id,
            'status' => HolidayCheckin::STATUS_PENDING,
            'arrived_at' => now(),
            'arrival_photo' => 'holiday_checkins/test.png',
            'arrival_location' => 'Lat: -6.2, Lng: 106.8',
        ]);
        Storage::disk(config('asrama.return_photo.disk', 'local'))->put('holiday_checkins/test.png', 'png');

        $this->actingAs($admin)->post(route('admin.holiday-checkins.verify', $checkin))
            ->assertRedirect()
            ->assertSessionHas('success');

        $checkin->refresh();
        $this->assertSame(HolidayCheckin::STATUS_SUDAH_SAMPAI, $checkin->status);
        $this->assertSame($admin->id, $checkin->verified_by);
        Notification::assertSentTo($user, HolidayCheckinVerified::class);
    }

    public function test_admin_can_reject_and_student_can_resubmit(): void
    {
        Notification::fake();

        [$user, $student] = $this->makeStudent();
        $admin = $this->makeAdmin();
        $window = HolidayWindow::create(['name' => 'Libur', 'is_open' => true, 'opened_at' => now()]);
        $checkin = HolidayCheckin::create([
            'holiday_window_id' => $window->id,
            'student_id' => $student->id,
            'status' => HolidayCheckin::STATUS_PENDING,
            'arrived_at' => now(),
            'arrival_photo' => 'holiday_checkins/test.png',
            'arrival_location' => 'Lat: -6.2, Lng: 106.8',
        ]);
        Storage::disk(config('asrama.return_photo.disk', 'local'))->put('holiday_checkins/test.png', 'png');

        $this->actingAs($admin)->post(route('admin.holiday-checkins.reject', $checkin), [
            'admin_note' => 'Foto blur',
        ])->assertRedirect()->assertSessionHas('success');

        $checkin->refresh();
        $this->assertSame(HolidayCheckin::STATUS_DI_ASRAMA, $checkin->status);
        $this->assertSame('Foto blur', $checkin->admin_note);
        $this->assertNull($checkin->arrival_photo);
        Storage::disk(config('asrama.return_photo.disk', 'local'))->assertMissing('holiday_checkins/test.png');
        Notification::assertSentTo($user, HolidayCheckinRejected::class);

        $this->actingAs($user)->post(route('student.holiday-checkin.arrive'), [
            'arrival_photo' => $this->validPhotoDataUri(),
            'arrival_location' => 'Lat: -6.200000, Lng: 106.816666',
        ])->assertRedirect()->assertSessionHas('success');

        $checkin->refresh();
        $this->assertSame(HolidayCheckin::STATUS_PENDING, $checkin->status);
        $this->assertNull($checkin->admin_note);
    }

    public function test_student_cannot_view_other_students_photo(): void
    {
        [$userA] = $this->makeStudent('A', 'NIM001');
        [$userB, $studentB] = $this->makeStudent('B', 'NIM002');
        $window = HolidayWindow::create(['name' => 'Libur', 'is_open' => true, 'opened_at' => now()]);
        $checkin = HolidayCheckin::create([
            'holiday_window_id' => $window->id,
            'student_id' => $studentB->id,
            'status' => HolidayCheckin::STATUS_PENDING,
            'arrival_photo' => 'holiday_checkins/test.png',
        ]);
        Storage::disk(config('asrama.return_photo.disk', 'local'))->put('holiday_checkins/test.png', 'png');

        $this->actingAs($userA)->get(route('student.holiday-checkin.photo', $checkin))->assertForbidden();
    }

    public function test_admin_can_export_csv(): void
    {
        $admin = $this->makeAdmin();
        [$user, $student] = $this->makeStudent();
        $window = HolidayWindow::create(['name' => 'Libur', 'is_open' => true, 'opened_at' => now()]);
        HolidayCheckin::create([
            'holiday_window_id' => $window->id,
            'student_id' => $student->id,
            'status' => HolidayCheckin::STATUS_PENDING,
            'arrived_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.holiday-checkins.export-csv', ['window_id' => $window->id]));
        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('NIM001', $response->streamedContent());
    }

    public function test_admin_can_reset_checkin(): void
    {
        $admin = $this->makeAdmin();
        [$user, $student] = $this->makeStudent();
        $window = HolidayWindow::create(['name' => 'Libur', 'is_open' => true, 'opened_at' => now()]);
        $checkin = HolidayCheckin::create([
            'holiday_window_id' => $window->id,
            'student_id' => $student->id,
            'status' => HolidayCheckin::STATUS_PENDING,
            'arrived_at' => now(),
        ]);

        $this->actingAs($admin)->post(route('admin.holiday-checkins.reset', $checkin))
            ->assertRedirect()->assertSessionHas('success');

        $checkin->refresh();
        $this->assertSame(HolidayCheckin::STATUS_DI_ASRAMA, $checkin->status);
        $this->assertNull($checkin->departed_at);
    }
}
