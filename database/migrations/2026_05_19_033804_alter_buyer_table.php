<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyers', function (Blueprint $table) {
            $table->renameColumn('Phone', 'PhoneNumber');
        });

        Schema::table('lecturers', function (Blueprint $table) {
            $table->renameColumn('Phone', 'PhoneNumber');
        });
    }

    public function down(): void
    {
        
    }
};