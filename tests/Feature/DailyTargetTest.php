<?php

namespace Tests\Feature;

use App\Models\SellerDailyTarget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyTargetTest extends TestCase
{
    use RefreshDatabase;

    private const REMINDER = 'App\\Notifications\\DailyTargetReminder';
    private const ACHIEVED = 'App\\Notifications\\DailyTargetAchieved';

    private function makeSeller(string $id = 'SL9401', bool $withShop = true): User
    {
        $user = User::factory()->create(['role' => 'seller', 'custom_id' => $id]);

        DB::table('sellers')->insert([
            'SellerID' => $id,
            'Username' => $user->name,
            'Email' => $user->email,
            'PhoneNumber' => $user->phoneNumber,
            'Role' => 'seller',
            'Certified' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($withShop) {
            DB::table('shops')->insert([
                'ShopID' => 'SP' . substr($id, 2),
                'Shopname' => 'Toko ' . $user->name,
                'SellerID' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $user;
    }

    private function addOrder(
        string $sellerId,
        string $orderId,
        float $amount,
        string $status = 'pending',
        ?string $date = null,
        string $productId = 'PR9400',
        string $buyerId = 'BY9400'
    ): void {
        if (! DB::table('buyers')->where('BuyerID', $buyerId)->exists()) {
            DB::table('buyers')->insert([
                'BuyerID' => $buyerId,
                'Username' => 'Pembeli ' . $buyerId,
                'Email' => strtolower($buyerId) . '@example.test',
                'PhoneNumber' => '081200000000',
                'Role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (! DB::table('product_catalogs')->where('ProductID', $productId)->exists()) {
            DB::table('product_catalogs')->insert([
                'ProductID' => $productId,
                'Productname' => 'Produk ' . $productId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('transactions')->insert([
            'transactionID' => $orderId . '01',
            'order_id' => $orderId,
            'product_id' => $productId,
            'buyerID' => $buyerId,
            'SellerID' => $sellerId,
            'quantity' => 1,
            'total_price' => $amount,
            'status' => $status,
            'created_at' => $date ?? now()->toDateString(),
        ]);
    }

    private function setTarget(User $seller, string $type, int $value, bool $reminder = true): SellerDailyTarget
    {
        $this->actingAs($seller)
            ->post(route('seller.target.update'), [
                'type' => $type,
                'target_value' => $value,
                'reminder_enabled' => $reminder ? '1' : '0',
            ])
            ->assertRedirect(route('seller.dashboard'));

        return SellerDailyTarget::where('seller_id', $seller->custom_id)->firstOrFail();
    }

    private function notificationCount(string $sellerId, string $type): int
    {
        return DB::table('notifications')
            ->where('notifiable_id', $sellerId)
            ->where('type', $type)
            ->count();
    }

    public function test_seller_can_set_and_update_daily_target(): void
    {
        $seller = $this->makeSeller();

        $target = $this->setTarget($seller, 'orders', 5);

        $this->assertSame('orders', $target->type);
        $this->assertSame(5, $target->target_value);
        $this->assertTrue($target->reminder_enabled);
        $this->assertDatabaseCount('seller_daily_targets', 1);

        $this->setTarget($seller, 'revenue', 250000, false);

        $target->refresh();

        $this->assertDatabaseCount('seller_daily_targets', 1);
        $this->assertSame('revenue', $target->type);
        $this->assertSame(250000, $target->target_value);
        $this->assertFalse($target->reminder_enabled);
    }

    public function test_target_input_is_validated(): void
    {
        $seller = $this->makeSeller('SL9402');

        $this->actingAs($seller)
            ->post(route('seller.target.update'), ['type' => 'omzet-ngawur', 'target_value' => 5])
            ->assertSessionHasErrors('type');

        $this->actingAs($seller)
            ->post(route('seller.target.update'), ['type' => 'orders', 'target_value' => 0])
            ->assertSessionHasErrors('target_value');

        $this->actingAs($seller)
            ->post(route('seller.target.update'), ['type' => 'orders', 'target_value' => 'banyak'])
            ->assertSessionHasErrors('target_value');

        $this->assertDatabaseCount('seller_daily_targets', 0);
    }

    public function test_order_progress_counts_only_todays_orders_of_that_seller(): void
    {
        $this->travelTo('2026-10-12 10:00:00');

        $seller = $this->makeSeller('SL9403');
        $otherSeller = $this->makeSeller('SL9404');

        $this->addOrder($seller->custom_id, 'TRX202610120001', 50000);
        $this->addOrder($seller->custom_id, 'TRX202610120002', 50000, 'completed');
        // Kemarin: tidak dihitung.
        $this->addOrder($seller->custom_id, 'TRX202610110003', 50000, 'pending', '2026-10-11');
        // Seller lain: tidak dihitung.
        $this->addOrder($otherSeller->custom_id, 'TRX202610120004', 50000);

        $progress = $this->setTarget($seller, 'orders', 5)->progress();

        $this->assertSame(2.0, $progress['value']);
        $this->assertSame(40, $progress['percent']);
        $this->assertFalse($progress['achieved']);
        $this->assertSame(3.0, $progress['remaining']);
        $this->assertSame('3 pesanan', $progress['remaining_label']);
    }

    public function test_revenue_progress_only_counts_paid_orders(): void
    {
        $this->travelTo('2026-10-12 10:00:00');

        $seller = $this->makeSeller('SL9405');

        $this->addOrder($seller->custom_id, 'TRX202610120011', 100000, 'completed');
        $this->addOrder($seller->custom_id, 'TRX202610120012', 50000, 'pending');

        $progress = $this->setTarget($seller, 'revenue', 200000)->progress();

        $this->assertSame(100000.0, $progress['value']);
        $this->assertSame(50, $progress['percent']);
        $this->assertSame('Rp 100.000', $progress['value_label']);
        $this->assertSame('Rp 100.000', $progress['remaining_label']);
    }

    public function test_progress_is_capped_at_one_hundred_percent_when_target_is_passed(): void
    {
        $this->travelTo('2026-10-12 10:00:00');

        $seller = $this->makeSeller('SL9406');

        $this->addOrder($seller->custom_id, 'TRX202610120021', 25000);
        $this->addOrder($seller->custom_id, 'TRX202610120022', 25000);
        $this->addOrder($seller->custom_id, 'TRX202610120023', 25000);

        $progress = $this->setTarget($seller, 'orders', 2)->progress();

        $this->assertSame(3.0, $progress['value']);
        $this->assertSame(100, $progress['percent']);
        $this->assertTrue($progress['achieved']);
        $this->assertSame(0.0, $progress['remaining']);
    }

    public function test_dashboard_shows_target_card_with_progress(): void
    {
        $this->travelTo('2026-10-12 10:00:00');

        $seller = $this->makeSeller('SL9407');
        $this->addOrder($seller->custom_id, 'TRX202610120031', 40000);
        $this->addOrder($seller->custom_id, 'TRX202610120032', 40000);

        $this->setTarget($seller, 'orders', 5);

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Target Harian')
            ->assertSee('2 pesanan')
            ->assertSee('Belum Tercapai')
            ->assertSee('3 pesanan');
    }

    public function test_dashboard_invites_seller_to_set_target_when_none_exists(): void
    {
        $seller = $this->makeSeller('SL9408');

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada target harian')
            ->assertSee('Atur Target');
    }

    public function test_daily_reminder_is_sent_only_once_per_day(): void
    {
        $this->travelTo('2026-10-12 09:00:00');

        $seller = $this->makeSeller('SL9409');
        $this->setTarget($seller, 'orders', 5);

        $this->actingAs($seller)->get(route('seller.dashboard'))->assertOk();
        $this->assertSame(1, $this->notificationCount($seller->custom_id, self::REMINDER));

        // Masih hari yang sama: tidak dikirim ulang.
        $this->actingAs($seller)->get(route('seller.dashboard'))->assertOk();
        $this->assertSame(1, $this->notificationCount($seller->custom_id, self::REMINDER));

        // Hari berikutnya: pengingat baru.
        $this->travelTo('2026-10-13 09:00:00');
        $this->actingAs($seller)->get(route('seller.dashboard'))->assertOk();

        $this->assertSame(2, $this->notificationCount($seller->custom_id, self::REMINDER));

        $this->assertStringContainsString(
            'Kurang 5 pesanan lagi',
            (string) DB::table('notifications')
                ->where('notifiable_id', $seller->custom_id)
                ->where('type', self::REMINDER)
                ->value('data')
        );
    }

    public function test_achievement_notification_is_sent_instead_of_reminder(): void
    {
        $this->travelTo('2026-10-12 20:00:00');

        $seller = $this->makeSeller('SL9410');
        $this->addOrder($seller->custom_id, 'TRX202610120041', 150000, 'completed');
        $this->setTarget($seller, 'revenue', 150000);

        $this->actingAs($seller)->get(route('seller.dashboard'))->assertOk();

        $this->assertSame(1, $this->notificationCount($seller->custom_id, self::ACHIEVED));
        $this->assertSame(0, $this->notificationCount($seller->custom_id, self::REMINDER));

        // Tidak diulang pada kunjungan berikutnya di hari yang sama.
        $this->actingAs($seller)->get(route('seller.dashboard'))->assertOk();
        $this->assertSame(1, $this->notificationCount($seller->custom_id, self::ACHIEVED));
    }

    public function test_reminder_is_skipped_when_disabled(): void
    {
        $this->travelTo('2026-10-12 09:00:00');

        $seller = $this->makeSeller('SL9411');
        $this->setTarget($seller, 'orders', 3, reminder: false);

        $this->actingAs($seller)->get(route('seller.dashboard'))->assertOk();

        $this->assertSame(0, $this->notificationCount($seller->custom_id, self::REMINDER));
        $this->assertSame(0, $this->notificationCount($seller->custom_id, self::ACHIEVED));
    }

    public function test_invalid_submission_returns_to_dashboard_with_error(): void
    {
        $seller = $this->makeSeller('SL9414');
        $this->setTarget($seller, 'orders', 5);

        $this->actingAs($seller)
            ->from(route('seller.dashboard'))
            ->post(route('seller.target.update'), ['type' => 'orders', 'target_value' => 0])
            ->assertRedirect(route('seller.dashboard'))
            ->assertSessionHasErrors('target_value');

        // Target lama tidak berubah saat input tidak valid.
        $target = SellerDailyTarget::where('seller_id', $seller->custom_id)->firstOrFail();
        $this->assertSame(5, $target->target_value);
    }

    public function test_seller_can_remove_daily_target(): void
    {
        $seller = $this->makeSeller('SL9412');
        $this->setTarget($seller, 'orders', 4);

        $this->actingAs($seller)
            ->delete(route('seller.target.destroy'))
            ->assertRedirect(route('seller.dashboard'));

        $this->assertDatabaseCount('seller_daily_targets', 0);
    }

    public function test_customer_cannot_set_daily_target(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'custom_id' => 'BY9413']);

        $this->actingAs($customer)
            ->post(route('seller.target.update'), ['type' => 'orders', 'target_value' => 5])
            ->assertRedirect(route('customer.dashboard'));

        $this->assertDatabaseCount('seller_daily_targets', 0);
    }
}
