<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\TrainingProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificationProgressTest extends TestCase
{
    use RefreshDatabase;

    private function makeLecturer(): User
    {
        $lecturer = User::factory()->create([
            'role' => 'lecturer',
            'custom_id' => 'D9901',
        ]);

        DB::table('lecturers')->insert([
            'LecturerID' => $lecturer->custom_id,
            'Username' => $lecturer->name,
            'Email' => $lecturer->email,
            'PhoneNumber' => $lecturer->phoneNumber,
            'Faculty' => 'Business',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $lecturer;
    }

    private function makeSeller(bool $certified = false): User
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => 'SL9901',
        ]);

        DB::table('sellers')->insert([
            'SellerID' => $seller->custom_id,
            'Username' => $seller->name,
            'Email' => $seller->email,
            'PhoneNumber' => $seller->phoneNumber,
            'Role' => 'seller',
            'Certified' => $certified,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $seller;
    }

    private function addCompletedModules(User $seller, User $lecturer, int $count): void
    {
        foreach (range(1, $count) as $number) {
            $trainingId = 'TR99'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);

            DB::table('trainings')->insert([
                'TrainingID' => $trainingId,
                'LecturerID' => $lecturer->custom_id,
                'Topic' => 'Modul Pelatihan '.$number,
                'Faculty' => 'Business',
                'Locations' => 'Online',
                'Schedule' => now()->addDays($number),
                'Description' => 'Materi pelatihan UMKM.',
                'session_status' => 'closed',
                'closed_at' => now(),
            ]);

            DB::table('registers')->insert([
                'TrainingID' => $trainingId,
                'SellerID' => $seller->custom_id,
                'attendance_status' => 'present',
                'attended_at' => now(),
                'marked_at' => now(),
            ]);
        }
    }

    public function test_certificate_cannot_be_issued_before_training_reaches_one_hundred_percent(): void
    {
        Storage::fake('public');

        $lecturer = $this->makeLecturer();
        $seller = $this->makeSeller();
        $this->addCompletedModules($seller, $lecturer, 9);

        $this->assertSame(9, TrainingProgress::completedModules($seller->custom_id));
        $this->assertSame(90, TrainingProgress::percentage(9));
        $this->assertFalse(TrainingProgress::isComplete($seller->custom_id));

        $this->actingAs($lecturer)
            ->from(route('lecturer.dashboard'))
            ->post(route('lecturer.upload-certificate', $seller->custom_id), [
                'certificate' => UploadedFile::fake()->create('sertifikat.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('lecturer.dashboard'))
            ->assertSessionHas('error');

        $this->assertFalse((bool) DB::table('sellers')->where('SellerID', $seller->custom_id)->value('Certified'));
        $this->assertEmpty(Storage::disk('public')->allFiles('certificates'));

        // Tambahkan modul ke-10 agar progres tepat mencapai 100%.
        DB::table('trainings')->insert([
            'TrainingID' => 'TR9910',
            'LecturerID' => $lecturer->custom_id,
            'Topic' => 'Modul Pelatihan 10',
            'Faculty' => 'Business',
            'Locations' => 'Online',
            'Schedule' => now()->addDays(10),
            'Description' => 'Materi pelatihan UMKM.',
            'session_status' => 'closed',
            'closed_at' => now(),
        ]);

        DB::table('registers')->insert([
            'TrainingID' => 'TR9910',
            'SellerID' => $seller->custom_id,
            'attendance_status' => 'present',
            'attended_at' => now(),
            'marked_at' => now(),
        ]);

        $this->actingAs($lecturer)
            ->from(route('lecturer.dashboard'))
            ->post(route('lecturer.upload-certificate', $seller->custom_id), [
                'certificate' => UploadedFile::fake()->create('sertifikat.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('lecturer.dashboard'))
            ->assertSessionHas('success');

        $this->assertTrue((bool) DB::table('sellers')->where('SellerID', $seller->custom_id)->value('Certified'));
        $this->assertCount(1, Storage::disk('public')->allFiles('certificates'));
    }

    public function test_stale_certified_status_cannot_bypass_one_hundred_percent_rule(): void
    {
        config(['marketplace.unlock_seller_onboarding' => false]);

        $seller = $this->makeSeller(certified: true);

        $this->actingAs($seller)
            ->get(route('seller.shop.create'))
            ->assertRedirect(route('seller.training.index'));

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Fitur Terkunci');

        $this->assertFalse((bool) DB::table('sellers')->where('SellerID', $seller->custom_id)->value('Certified'));
    }
}
