<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            // SQLite/PostgreSQL tidak mendukung "MODIFY"/"DROP PRIMARY KEY" ala MySQL.
            // custom_id sudah UNIQUE sejak create_users_table, jadi aman untuk test.
            return;
        }

        // 1. Pastikan custom_id tidak boleh NULL sebelum jadi PK
        DB::statement('ALTER TABLE users MODIFY custom_id VARCHAR(255) NOT NULL');

        // 2. Drop PK lama, hapus kolom id, set custom_id sebagai PK baru
        DB::statement('ALTER TABLE users DROP PRIMARY KEY, DROP COLUMN id, ADD PRIMARY KEY (custom_id)');
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        // Rollback: kembalikan kolom id sebagai PK (sesuaikan tipe data jika perlu)
        DB::statement('ALTER TABLE users DROP PRIMARY KEY, DROP COLUMN custom_id, ADD COLUMN id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY FIRST');
    }
};
