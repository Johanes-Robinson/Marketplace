<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\TrainingProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TrainingAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function makeLecturer(string $id = 'D9951'): User
    {
        $lecturer = User::factory()->create([
            'role' => 'lecturer',
            'custom_id' => $id,
        ]);

        DB::table('lecturers')->insert([
            'LecturerID' => $id,
            'Username' => $lecturer->name,
            'Email' => $lecturer->email,
            'PhoneNumber' => $lecturer->phoneNumber,
            'Faculty' => 'Business',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $lecturer;
    }

    private function makeSeller(string $id, string $email): User
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => $id,
            'email' => $email,
        ]);

        DB::table('sellers')->insert([
            'SellerID' => $id,
            'Username' => $seller->name,
            'Email' => $email,
            'PhoneNumber' => $seller->phoneNumber,
            'Role' => 'seller',
            'Certified' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $seller;
    }

    private function makeTraining(string $id, User $lecturer): void
    {
        DB::table('trainings')->insert([
            'TrainingID' => $id,
            'LecturerID' => $lecturer->custom_id,
            'Topic' => 'Pelatihan Absensi',
            'Faculty' => 'Business',
            'Locations' => 'Online',
            'Schedule' => now(),
            'Description' => 'Pelatihan untuk pengujian absensi.',
            'session_status' => 'open',
        ]);
    }

    private function register(string $trainingId, User $seller): void
    {
        DB::table('registers')->insert([
            'TrainingID' => $trainingId,
            'SellerID' => $seller->custom_id,
        ]);
    }

    public function test_registration_immediately_counts_toward_progress(): void
    {
        $lecturer = $this->makeLecturer();
        $seller = $this->makeSeller('SL9951', 'seller9951@example.test');
        $this->makeTraining('TR9951', $lecturer);
        $this->register('TR9951', $seller);

        $this->assertSame(1, TrainingProgress::completedModules($seller->custom_id));

        $this->actingAs($lecturer)
            ->get(route('lecturer.training.edit', 'TR9951'))
            ->assertOk()
            ->assertSee('Tutup Sesi')
            ->assertSee('Hadir')
            ->assertSee('Tidak Hadir')
            ->assertSee('Belum Diabsen');

        $this->actingAs($lecturer)
            ->from(route('lecturer.training.edit', 'TR9951'))
            ->post(route('lecturer.training.attendance', ['TR9951', $seller->custom_id]), [
                'attendance_status' => 'present',
            ])
            ->assertSessionHas('success');

        $this->assertSame(1, TrainingProgress::completedModules($seller->custom_id));

        $this->actingAs($lecturer)
            ->from(route('lecturer.training.edit', 'TR9951'))
            ->post(route('lecturer.training.close', 'TR9951'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('trainings', [
            'TrainingID' => 'TR9951',
            'session_status' => 'closed',
        ]);
        $this->assertSame(1, TrainingProgress::completedModules($seller->custom_id));

        $this->actingAs($lecturer)
            ->from(route('lecturer.training.edit', 'TR9951'))
            ->post(route('lecturer.training.attendance', ['TR9951', $seller->custom_id]), [
                'attendance_status' => 'absent',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('registers', [
            'TrainingID' => 'TR9951',
            'SellerID' => $seller->custom_id,
            'attendance_status' => 'present',
        ]);

        $this->actingAs($seller)
            ->post(route('seller.training.join', 'TR9951'))
            ->assertSessionHas('error');
    }

    public function test_progress_does_not_depend_on_attendance_status(): void
    {
        $lecturer = $this->makeLecturer('D9952');
        $presentSeller = $this->makeSeller('SL9952', 'seller9952@example.test');
        $absentSeller = $this->makeSeller('SL9953', 'seller9953@example.test');
        $this->makeTraining('TR9952', $lecturer);
        $this->register('TR9952', $presentSeller);
        $this->register('TR9952', $absentSeller);

        $this->actingAs($lecturer)
            ->post(route('lecturer.training.attendance', ['TR9952', $presentSeller->custom_id]), [
                'attendance_status' => 'present',
            ]);
        $this->actingAs($lecturer)
            ->post(route('lecturer.training.attendance', ['TR9952', $absentSeller->custom_id]), [
                'attendance_status' => 'absent',
            ]);
        $this->actingAs($lecturer)->post(route('lecturer.training.close', 'TR9952'));

        $this->assertSame(1, TrainingProgress::completedModules($presentSeller->custom_id));
        $this->assertSame(1, TrainingProgress::completedModules($absentSeller->custom_id));
    }

    public function test_session_cannot_close_while_any_participant_is_unmarked(): void
    {
        $lecturer = $this->makeLecturer('D9953');
        $firstSeller = $this->makeSeller('SL9954', 'seller9954@example.test');
        $secondSeller = $this->makeSeller('SL9955', 'seller9955@example.test');
        $this->makeTraining('TR9953', $lecturer);
        $this->register('TR9953', $firstSeller);
        $this->register('TR9953', $secondSeller);

        $this->actingAs($lecturer)
            ->post(route('lecturer.training.attendance', ['TR9953', $firstSeller->custom_id]), [
                'attendance_status' => 'present',
            ]);

        $this->actingAs($lecturer)
            ->from(route('lecturer.training.edit', 'TR9953'))
            ->post(route('lecturer.training.close', 'TR9953'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('trainings', [
            'TrainingID' => 'TR9953',
            'session_status' => 'open',
        ]);
    }

    public function test_other_lecturer_cannot_mark_attendance_or_close_session(): void
    {
        $owner = $this->makeLecturer('D9954');
        $otherLecturer = $this->makeLecturer('D9955');
        $seller = $this->makeSeller('SL9956', 'seller9956@example.test');
        $this->makeTraining('TR9954', $owner);
        $this->register('TR9954', $seller);

        $this->actingAs($otherLecturer)
            ->post(route('lecturer.training.attendance', ['TR9954', $seller->custom_id]), [
                'attendance_status' => 'present',
            ])
            ->assertNotFound();

        $this->actingAs($otherLecturer)
            ->post(route('lecturer.training.close', 'TR9954'))
            ->assertNotFound();

        $this->assertDatabaseHas('trainings', [
            'TrainingID' => 'TR9954',
            'session_status' => 'open',
        ]);
    }
}
