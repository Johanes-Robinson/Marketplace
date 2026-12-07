<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TrainingParticipantTest extends TestCase
{
    use RefreshDatabase;

    private function makeLecturer(string $id = 'D9801'): User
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

    private function makeSeller(
        string $id,
        string $name,
        string $email,
        string $phone,
        bool $certified = false
    ): User {
        $seller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => $id,
            'name' => $name,
            'email' => $email,
            'phoneNumber' => $phone,
        ]);

        DB::table('sellers')->insert([
            'SellerID' => $id,
            'Username' => $name,
            'Email' => $email,
            'PhoneNumber' => $phone,
            'Role' => 'seller',
            'Certified' => $certified,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $seller;
    }

    private function makeTraining(string $id, string $lecturerId, string $title): void
    {
        DB::table('trainings')->insert([
            'TrainingID' => $id,
            'LecturerID' => $lecturerId,
            'Topic' => $title,
            'Faculty' => 'Business',
            'Locations' => 'Online',
            'Schedule' => now()->addDay(),
            'Description' => 'Materi pelatihan UMKM.',
            'session_status' => 'closed',
            'closed_at' => now(),
        ]);
    }

    public function test_lecturer_sees_participants_and_their_training_progress(): void
    {
        $lecturer = $this->makeLecturer();
        $this->makeTraining('TR9801', $lecturer->custom_id, 'Pelatihan Utama');
        $this->makeTraining('TR9802', $lecturer->custom_id, 'Pelatihan Lanjutan');
        $this->makeTraining('TR9803', $lecturer->custom_id, 'Pelatihan Tambahan');

        $participant = $this->makeSeller(
            'SL9801',
            'Ayu Peserta',
            'ayu@example.test',
            '081234567801',
            certified: true
        );
        $secondParticipant = $this->makeSeller(
            'SL9802',
            'Budi Peserta',
            'budi@example.test',
            '081234567802'
        );
        $notParticipant = $this->makeSeller(
            'SL9803',
            'Citra Bukan Peserta',
            'citra@example.test',
            '081234567803'
        );

        DB::table('shops')->insert([
            'ShopID' => 'SHP9801',
            'Shopname' => 'Toko Ayu',
            'SellerID' => $participant->custom_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (['TR9801', 'TR9802', 'TR9803'] as $trainingId) {
            DB::table('registers')->insert([
                'TrainingID' => $trainingId,
                'SellerID' => $participant->custom_id,
                'attendance_status' => 'present',
                'attended_at' => now(),
                'marked_at' => now(),
            ]);
        }

        DB::table('registers')->insert([
            'TrainingID' => 'TR9801',
            'SellerID' => $secondParticipant->custom_id,
            'attendance_status' => 'present',
            'attended_at' => now(),
            'marked_at' => now(),
        ]);

        DB::table('registers')->insert([
            'TrainingID' => 'TR9802',
            'SellerID' => $notParticipant->custom_id,
            'attendance_status' => 'present',
            'attended_at' => now(),
            'marked_at' => now(),
        ]);

        $this->actingAs($lecturer)
            ->get(route('lecturer.training.edit', 'TR9801'))
            ->assertOk()
            ->assertSee('Data Peserta')
            ->assertSee('Ayu Peserta')
            ->assertSee('ayu@example.test')
            ->assertSee('081234567801')
            ->assertSee('Toko Ayu')
            ->assertSee('3/10 modul')
            ->assertSee('30%')
            ->assertSee('Berproses')
            ->assertSee('Budi Peserta')
            ->assertSee('1/10 modul')
            ->assertSee('Belum membuka toko')
            ->assertDontSee('Citra Bukan Peserta');
    }

    public function test_lecturer_cannot_view_participants_of_another_lecturers_training(): void
    {
        $owner = $this->makeLecturer('D9802');
        $otherLecturer = $this->makeLecturer('D9803');
        $this->makeTraining('TR9804', $owner->custom_id, 'Pelatihan Privat');

        $this->actingAs($otherLecturer)
            ->get(route('lecturer.training.edit', 'TR9804'))
            ->assertNotFound();
    }
}
