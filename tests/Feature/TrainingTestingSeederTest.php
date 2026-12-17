<?php

namespace Tests\Feature;

use Database\Seeders\TrainingTestingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TrainingTestingSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_a_dummy_lecturer_and_ten_open_trainings_idempotently(): void
    {
        $this->seed(TrainingTestingSeeder::class);
        $this->seed(TrainingTestingSeeder::class);

        $this->assertDatabaseCount('trainings', 10);
        $this->assertDatabaseHas('users', [
            'custom_id' => 'D9000',
            'email' => 'dosen.dummy@binus.edu',
            'role' => 'lecturer',
        ]);
        $this->assertDatabaseHas('lecturers', [
            'LecturerID' => 'D9000',
            'Email' => 'dosen.dummy@binus.edu',
        ]);
        $this->assertSame(10, DB::table('trainings')->where('session_status', 'open')->count());
        $this->assertSame(10, DB::table('trainings')->where('LecturerID', 'D9000')->count());
    }
}
