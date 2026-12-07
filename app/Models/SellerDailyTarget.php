<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Target harian penjual: satu baris per seller, berlaku berulang tiap hari.
 * Capaian harian dihitung dari tabel transactions (tanggal created_at).
 */
class SellerDailyTarget extends Model
{
    public const TYPE_ORDERS = 'orders';
    public const TYPE_REVENUE = 'revenue';

    public const TYPES = [
        self::TYPE_ORDERS => 'Jumlah pesanan',
        self::TYPE_REVENUE => 'Omzet (Rp)',
    ];

    protected $fillable = [
        'seller_id',
        'type',
        'target_value',
        'reminder_enabled',
        'last_reminded_on',
        'last_celebrated_on',
    ];

    protected $casts = [
        'target_value' => 'integer',
        'reminder_enabled' => 'boolean',
        'last_reminded_on' => 'date',
        'last_celebrated_on' => 'date',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id', 'custom_id');
    }

    /**
     * Jumlah pesanan yang masuk hari ini (semua status kecuali dibatalkan).
     */
    public static function ordersToday(string $sellerId): int
    {
        return (int) Transaction::query()
            ->where('SellerID', $sellerId)
            ->whereDate('created_at', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->distinct()
            ->count('order_id');
    }

    /**
     * Omzet hari ini: hanya transaksi yang sudah dibayar (status completed).
     */
    public static function revenueToday(string $sellerId): float
    {
        return (float) Transaction::query()
            ->where('SellerID', $sellerId)
            ->whereDate('created_at', now()->toDateString())
            ->where('status', 'completed')
            ->sum('total_price');
    }

    public static function metricFor(string $type, string $sellerId): float
    {
        return $type === self::TYPE_REVENUE
            ? self::revenueToday($sellerId)
            : (float) self::ordersToday($sellerId);
    }

    public static function formatMetric(float $value, string $type): string
    {
        if ($type === self::TYPE_REVENUE) {
            return 'Rp ' . number_format($value, 0, ',', '.');
        }

        return number_format($value, 0, ',', '.') . ' pesanan';
    }

    public function valueToday(): float
    {
        return self::metricFor($this->type, $this->seller_id);
    }

    /**
     * Ringkasan capaian target hari ini untuk ditampilkan di dashboard.
     *
     * @return array<string, mixed>
     */
    public function progress(): array
    {
        $value = $this->valueToday();
        $target = max(1, (int) $this->target_value);
        $remaining = max(0.0, $target - $value);
        $achieved = $value >= $target;

        return [
            'value' => $value,
            'target' => $target,
            'percent' => (int) min(100, round($value / $target * 100)),
            'achieved' => $achieved,
            'remaining' => $remaining,
            'type' => $this->type,
            'value_label' => self::formatMetric($value, $this->type),
            'target_label' => self::formatMetric((float) $target, $this->type),
            'remaining_label' => self::formatMetric($remaining, $this->type),
        ];
    }

    public function wasRemindedToday(): bool
    {
        return $this->last_reminded_on?->toDateString() === now()->toDateString();
    }

    public function wasCelebratedToday(): bool
    {
        return $this->last_celebrated_on?->toDateString() === now()->toDateString();
    }
}
