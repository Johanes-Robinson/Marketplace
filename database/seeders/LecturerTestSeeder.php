<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LecturerTestSeeder extends Seeder
{
    public function run(): void
    {
        $lecturerId = 'D9999';
        $name = 'Dosen Testing';
        $email = 'dosen.testing@binusianmarket.test';
        $phone = '081234567899';
        $faculty = 'Business';
        $password = 'DosenTesting123!';

        User::updateOrCreate(
            ['custom_id' => $lecturerId],
            [
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'lecturer',
                'phoneNumber' => $phone,
                'Faculty' => $faculty,
                'email_verified_at' => now(),
            ]
        );

        DB::table('lecturers')->updateOrInsert(
            ['LecturerID' => $lecturerId],
            [
                'Username' => $name,
                'Email' => $email,
                'PhoneNumber' => $phone,
                'Faculty' => $faculty,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
