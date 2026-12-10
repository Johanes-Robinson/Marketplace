<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterSeeder extends Seeder
{
    public function run()
    {
        $file = database_path('seeders/csv/Lecture_Master.csv');

        if (($handle = fopen($file, 'r')) !== false) {
            // Skip baris pertama (Header)
            fgetcsv($handle, 0, ';');

            $dataToInsert = [];
            while (($row = fgetcsv($handle, 0, ';')) !== false) {
                // Pastikan baris tidak kosong
                if (count($row) < 3) {
                    continue;
                }

                $dataToInsert[] = [
                    // SESUAIKAN INDEX INI DENGAN KOLOM DI EXCEL LU
                    // $row[0] = Kolom A, $row[1] = Kolom B, $row[2] = Kolom C
                    'lecture_id' => $row[0], // Misal LectureID di kolom C
                    'username' => $row[1], // Misal Username di kolom B
                    'faculty' => $row[2], // Misal Faculty di kolom A
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (count($dataToInsert) >= 100) {
                    DB::table('Lecture_Master')->upsert(
                        $dataToInsert,
                        ['lecture_id'],
                        ['username', 'faculty', 'updated_at']
                    );
                    $dataToInsert = [];
                }
            }

            if (! empty($dataToInsert)) {
                DB::table('Lecture_Master')->upsert(
                    $dataToInsert,
                    ['lecture_id'],
                    ['username', 'faculty', 'updated_at']
                );
            }

            fclose($handle);
            $this->command->info('Data master dosen berhasil disinkronkan.');
        } else {
            $this->command->error('File CSV gak ketemu!');
        }
    }
}
