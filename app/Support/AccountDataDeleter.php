<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

final class AccountDataDeleter
{
    public static function delete(User $user): void
    {
        $userId = (string) $user->custom_id;
        $email = (string) $user->email;
        $publicFiles = [];
        $privateFiles = [];

        $seller = DB::table('sellers')->where('SellerID', $userId)->first();
        $shops = DB::table('shops')
            ->where('SellerID', $userId)
            ->get(['ShopID', 'Logo', 'QRISPath']);
        $shopIds = $shops->pluck('ShopID')->filter()->values()->all();

        $productIds = [];
        if ($shopIds !== []) {
            $productIds = DB::table('product_catalogs')
                ->whereIn('ShopID', $shopIds)
                ->pluck('ProductID')
                ->merge(
                    DB::table('product_supplies')
                        ->whereIn('ShopID', $shopIds)
                        ->pluck('ProductID')
                )
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        $products = $productIds === []
            ? collect()
            : DB::table('product_catalogs')
                ->whereIn('ProductID', $productIds)
                ->get(['ProductID', 'PictureURL']);

        $transactions = DB::table('transactions')
            ->where(function ($query) use ($userId): void {
                $query->where('buyerID', $userId)
                    ->orWhere('SellerID', $userId)
                    ->orWhere('payment_confirmed_by', $userId);
            })
            ->get(['payment_proof_path']);

        $publicFiles = array_merge(
            $publicFiles,
            self::storedPaths([$user->profile_photo ?? null]),
            $shops->flatMap(fn ($shop) => self::storedPaths([$shop->Logo, $shop->QRISPath]))->all(),
            $products->flatMap(fn ($product) => self::storedPaths([$product->PictureURL]))->all(),
            self::storedPaths([$seller->CertificatePath ?? null])
        );
        $privateFiles = self::storedPaths(
            $transactions->pluck('payment_proof_path')->all()
        );

        DB::transaction(function () use ($user, $userId, $email, $shopIds, $productIds): void {
            DB::table('transactions')
                ->where(function ($query) use ($userId): void {
                    $query->where('buyerID', $userId)
                        ->orWhere('SellerID', $userId)
                        ->orWhere('payment_confirmed_by', $userId);
                })
                ->delete();

            if ($productIds !== []) {
                DB::table('product_supplies')->whereIn('ProductID', $productIds)->delete();
                DB::table('product_catalogs')->whereIn('ProductID', $productIds)->delete();
            }

            DB::table('carts')->where('BuyerID', $userId)->delete();
            DB::table('registers')->where('SellerID', $userId)->delete();
            DB::table('trainings')->where('LecturerID', $userId)->delete();

            if ($shopIds !== []) {
                DB::table('shops')->whereIn('ShopID', $shopIds)->delete();
            }

            DB::table('seller_daily_targets')->where('seller_id', $userId)->delete();
            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $userId)
                ->delete();
            DB::table('sessions')->where('user_id', $userId)->delete();
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            DB::table('sellers')->where('SellerID', $userId)->delete();
            DB::table('buyers')->where('BuyerID', $userId)->delete();
            DB::table('lecturers')->where('LecturerID', $userId)->delete();

            // Relasi chat, diskusi, target, dan profil lain ikut cascade dari user.
            DB::table('users')->where('custom_id', $userId)->delete();
        });

        self::deleteFiles('public', $publicFiles);
        self::deleteFiles('local', $privateFiles);
    }

    /**
     * @param  array<int, string|null>  $paths
     * @return array<int, string>
     */
    private static function storedPaths(array $paths): array
    {
        return collect($paths)
            ->map(fn ($path) => Media::diskPath($path))
            ->filter(fn (string $path) => $path !== ''
                && ! str_starts_with($path, 'data:')
                && ! preg_match('#^https?://#i', $path))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>  $paths
     */
    private static function deleteFiles(string $disk, array $paths): void
    {
        if ($paths === []) {
            return;
        }

        try {
            Storage::disk($disk)->delete($paths);
        } catch (\Throwable $exception) {
            Log::warning('Gagal menghapus sebagian file akun.', [
                'disk' => $disk,
                'paths' => $paths,
                'exception' => $exception,
            ]);
        }
    }
}
