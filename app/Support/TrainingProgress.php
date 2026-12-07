<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class TrainingProgress
{
    public const REQUIRED_MODULES = 10;

    public static function completedModules(string $sellerId): int
    {
        return DB::table('registers')
            ->join('trainings', 'registers.TrainingID', '=', 'trainings.TrainingID')
            ->where('registers.SellerID', $sellerId)
            ->where('registers.attendance_status', 'present')
            ->where('trainings.session_status', 'closed')
            ->distinct()
            ->count('registers.TrainingID');
    }

    /**
     * @param  array<int, string>  $sellerIds
     * @return array<string, int>
     */
    public static function completedModulesForSellers(array $sellerIds): array
    {
        if ($sellerIds === []) {
            return [];
        }

        return DB::table('registers')
            ->join('trainings', 'registers.TrainingID', '=', 'trainings.TrainingID')
            ->whereIn('registers.SellerID', $sellerIds)
            ->where('registers.attendance_status', 'present')
            ->where('trainings.session_status', 'closed')
            ->select('registers.SellerID', DB::raw('COUNT(DISTINCT registers.TrainingID) as total'))
            ->groupBy('registers.SellerID')
            ->pluck('total', 'registers.SellerID')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    public static function percentage(int $completedModules): int
    {
        if (self::REQUIRED_MODULES <= 0) {
            return 100;
        }

        return min(
            (int) floor(($completedModules / self::REQUIRED_MODULES) * 100),
            100
        );
    }

    public static function isComplete(string $sellerId): bool
    {
        return self::completedModules($sellerId) >= self::REQUIRED_MODULES;
    }

    public static function syncCertification(string $sellerId): bool
    {
        $isComplete = self::isComplete($sellerId);

        DB::table('sellers')
            ->where('SellerID', $sellerId)
            ->update([
                'Certified' => $isComplete ? 1 : 0,
                'updated_at' => now(),
            ]);

        return $isComplete;
    }
}
