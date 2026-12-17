<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TrainingTestingSeeder extends Seeder
{
    public function run(): void
    {
        $lecturerId = 'D9000';
        $lecturerName = 'Dosen Dummy Testing';
        $lecturerEmail = 'dosen.dummy@binus.edu';

        $lecturer = User::firstOrNew(['custom_id' => $lecturerId]);

        if (! $lecturer->exists) {
            $lecturer->password = Hash::make(Str::random(48));
        }

        $lecturer->forceFill([
            'name' => $lecturerName,
            'email' => $lecturerEmail,
            'role' => 'lecturer',
            'phoneNumber' => '081200000000',
            'Faculty' => 'Business',
            'email_verified_at' => now(),
        ])->save();

        DB::table('lecturers')->updateOrInsert(
            ['LecturerID' => $lecturerId],
            [
                'Username' => $lecturerName,
                'Email' => $lecturerEmail,
                'PhoneNumber' => '081200000000',
                'Faculty' => 'Business',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $topics = [
            'Dasar Kewirausahaan UMKM',
            'Riset Pasar dan Validasi Produk',
            'Perencanaan Model Bisnis',
            'Manajemen Produk dan Harga',
            'Pemasaran Digital UMKM',
            'Fotografi Produk Sederhana',
            'Layanan Pelanggan UMKM',
            'Pencatatan Keuangan Dasar',
            'Pembayaran Digital dan QRIS',
            'Etika Bisnis dan Kesiapan Toko',
        ];

        foreach ($topics as $index => $topic) {
            $trainingId = 'TR9'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);

            DB::table('trainings')->updateOrInsert(
                ['TrainingID' => $trainingId],
                [
                    'LecturerID' => $lecturerId,
                    'Topic' => $topic,
                    'Faculty' => 'Business',
                    'Locations' => 'Online',
                    'Schedule' => now()->addDays($index + 1)->setTime(9, 0),
                    'Description' => 'Modul pelatihan UMKM untuk kebutuhan pengujian alur seller dan pembukaan toko.',
                    'session_status' => 'open',
                    'closed_at' => null,
                ]
            );
        }
    }
}
