<?php

namespace Tests\Feature;

use Database\Seeders\MasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MasterSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_lecturer_master_csv_can_be_imported_and_reimported(): void
    {
        $this->seed(MasterSeeder::class);

        $this->assertSame(1526, DB::table('lecture_master')->count());
        $this->assertDatabaseHas('lecture_master', [
            'lecture_id' => 'D5977',
            'username' => 'FARIS KASENDA',
            'faculty' => 'Akuntansi',
        ]);

        $this->seed(MasterSeeder::class);

        $this->assertSame(1526, DB::table('lecture_master')->count());
    }
}
