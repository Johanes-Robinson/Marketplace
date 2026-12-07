<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('payment_proof_status', 20)->nullable()->after('payment_proof_uploaded_at');
            $table->text('payment_rejection_reason')->nullable()->after('payment_proof_status');
            $table->string('payment_confirmed_by', 6)->nullable()->after('payment_rejection_reason');
            $table->timestamp('payment_confirmed_at')->nullable()->after('payment_confirmed_by');
        });

        DB::table('transactions')
            ->whereNotNull('payment_proof_path')
            ->where('status', 'completed')
            ->update(['payment_proof_status' => 'approved']);

        DB::table('transactions')
            ->whereNotNull('payment_proof_path')
            ->where('status', '!=', 'completed')
            ->update(['payment_proof_status' => 'submitted']);
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'payment_proof_status',
                'payment_rejection_reason',
                'payment_confirmed_by',
                'payment_confirmed_at',
            ]);
        });
    }
};
