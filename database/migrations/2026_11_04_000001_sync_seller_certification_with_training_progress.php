<?php

use App\Support\TrainingProgress;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('sellers')->update([
            'Certified' => false,
            'updated_at' => now(),
        ]);

        $completedSellerIds = DB::table('registers')
            ->select('SellerID')
            ->groupBy('SellerID')
            ->havingRaw('COUNT(DISTINCT TrainingID) >= ?', [TrainingProgress::REQUIRED_MODULES])
            ->pluck('SellerID');

        if ($completedSellerIds->isNotEmpty()) {
            DB::table('sellers')
                ->whereIn('SellerID', $completedSellerIds)
                ->update([
                    'Certified' => true,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Status sebelumnya tidak dapat direkonstruksi dengan aman.
    }
};
