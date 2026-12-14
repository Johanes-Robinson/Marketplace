<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AccountDeletionCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_account_removes_all_owned_data_and_files(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create([
            'custom_id' => 'B9401',
            'role' => 'customer',
            'profile_photo' => 'profile_photos/profile_B9401.jpg',
        ]);
        $otherUser = User::factory()->create([
            'custom_id' => 'BY9402',
            'role' => 'customer',
        ]);

        Storage::disk('public')->put('profile_photos/profile_B9401.jpg', 'profile');
        Storage::disk('public')->put('certificates/cert_B9401.pdf', 'certificate');
        Storage::disk('public')->put('shop_logos/shop_B9401.jpg', 'logo');
        Storage::disk('public')->put('qris/qris_B9401.jpg', 'qris');
        Storage::disk('public')->put('products/prod_B9401.jpg', 'product');
        Storage::disk('local')->put('payment_proofs/proof_B9401.jpg', 'proof');

        DB::table('buyers')->insert($this->partyRow('buyers', 'BuyerID', 'B9401', $user->email));
        DB::table('buyers')->insert($this->partyRow('buyers', 'BuyerID', 'BY9402', $otherUser->email));
        DB::table('sellers')->insert($this->partyRow('sellers', 'SellerID', 'B9401', $user->email) + [
            'Certified' => true,
            'CertificatePath' => 'certificates/cert_B9401.pdf',
        ]);
        DB::table('lecturers')->insert($this->partyRow('lecturers', 'LecturerID', 'B9401', $user->email));

        DB::table('shops')->insert([
            'ShopID' => 'SH9401',
            'Shopname' => 'Toko Uji',
            'SellerID' => 'B9401',
            'Description' => 'Toko untuk pengujian.',
            'Logo' => 'shop_logos/shop_B9401.jpg',
            'QRISPath' => 'qris/qris_B9401.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('product_catalogs')->insert([
            'ProductID' => 'PR9401',
            'Productname' => 'Produk Uji',
            'ProductDescription' => 'Produk untuk pengujian.',
            'ProductCategory' => 'Uji',
            'PictureURL' => 'products/prod_B9401.jpg',
            'ShopID' => 'SH9401',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('product_supplies')->insert([
            'ProductID' => 'PR9401',
            'ShopID' => 'SH9401',
            'Quantity' => 5,
            'Price' => 10000,
        ]);

        DB::table('carts')->insert([
            'CartID' => 'CR9401',
            'ProductID' => 'PR9401',
            'Quantity' => 1,
            'BuyerID' => 'B9401',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('transactions')->insert([
            'transactionID' => 'TRX2026121400001',
            'order_id' => 'TRX202612140001',
            'product_id' => 'PR9401',
            'buyerID' => 'B9401',
            'SellerID' => 'B9401',
            'quantity' => 1,
            'total_price' => 10000,
            'status' => 'completed',
            'payment_proof_path' => 'payment_proofs/proof_B9401.jpg',
            'payment_proof_uploaded_at' => now(),
            'payment_proof_status' => 'approved',
            'payment_confirmed_by' => 'B9401',
            'payment_confirmed_at' => now(),
            'created_at' => now()->toDateString(),
        ]);

        $conversationId = DB::table('conversations')->insertGetId([
            'type' => 'buyer_seller',
            'participant_one' => 'B9401',
            'participant_two' => 'BY9402',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('messages')->insert([
            'conversation_id' => $conversationId,
            'sender_id' => 'B9401',
            'body' => 'Pesan uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('discussion_rooms')->insertGetId([
            'title' => 'Ruang Uji',
            'category' => 'Tanya Jawab',
            'description' => 'Ruang untuk pengujian.',
            'creator_id' => 'B9401',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('discussion_room_members')->insert([
            'room_id' => $roomId,
            'user_id' => 'B9401',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('discussion_messages')->insert([
            'room_id' => $roomId,
            'sender_id' => 'B9401',
            'body' => 'Pesan diskusi uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('trainings')->insert([
            'TrainingID' => 'TR9401',
            'LecturerID' => 'B9401',
            'Topic' => 'Pelatihan Uji',
            'Faculty' => 'Uji',
            'Schedule' => now()->addDay(),
            'Locations' => 'Online',
            'Description' => 'Pelatihan untuk pengujian.',
        ]);
        DB::table('registers')->insert([
            'TrainingID' => 'TR9401',
            'SellerID' => 'B9401',
        ]);
        DB::table('seller_daily_targets')->insert([
            'seller_id' => 'B9401',
            'type' => 'orders',
            'target_value' => 10,
            'reminder_enabled' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\TestNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => 'B9401',
            'data' => json_encode(['message' => 'Uji']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('sessions')->insert([
            'id' => 'session-B9401',
            'user_id' => 'B9401',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => 'token-uji',
            'created_at' => now(),
        ]);

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();

        foreach (['users', 'buyers', 'sellers', 'lecturers', 'shops', 'product_catalogs',
            'product_supplies', 'carts', 'transactions', 'conversations', 'messages',
            'discussion_rooms', 'discussion_room_members', 'discussion_messages',
            'trainings', 'registers', 'seller_daily_targets', 'notifications'] as $table) {
            $column = match ($table) {
                'users' => 'custom_id',
                'buyers' => 'BuyerID',
                'sellers' => 'SellerID',
                'lecturers' => 'LecturerID',
                'shops' => 'SellerID',
                'conversations' => 'participant_one',
                'discussion_rooms' => 'creator_id',
                'discussion_room_members' => 'user_id',
                'discussion_messages' => 'sender_id',
                'trainings' => 'LecturerID',
                'registers' => 'SellerID',
                'seller_daily_targets' => 'seller_id',
                'notifications' => 'notifiable_id',
                default => 'B9401',
            };

            $this->assertDatabaseMissing($table, [$column => 'B9401']);
        }

        $this->assertDatabaseMissing('product_catalogs', ['ProductID' => 'PR9401']);
        $this->assertDatabaseMissing('product_supplies', ['ProductID' => 'PR9401']);
        $this->assertDatabaseMissing('carts', ['CartID' => 'CR9401']);
        $this->assertDatabaseMissing('transactions', ['transactionID' => 'TRX2026121400001']);
        $this->assertDatabaseMissing('sessions', ['user_id' => 'B9401']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->assertDatabaseHas('users', ['custom_id' => 'BY9402']);
        $this->assertDatabaseHas('buyers', ['BuyerID' => 'BY9402']);

        Storage::disk('public')->assertMissing('profile_photos/profile_B9401.jpg');
        Storage::disk('public')->assertMissing('certificates/cert_B9401.pdf');
        Storage::disk('public')->assertMissing('shop_logos/shop_B9401.jpg');
        Storage::disk('public')->assertMissing('qris/qris_B9401.jpg');
        Storage::disk('public')->assertMissing('products/prod_B9401.jpg');
        Storage::disk('local')->assertMissing('payment_proofs/proof_B9401.jpg');
    }

    private function partyRow(string $table, string $key, string $id, string $email): array
    {
        return match ($table) {
            'buyers' => [
                $key => $id,
                'Username' => 'User '.$id,
                'Email' => $email,
                'PhoneNumber' => '081234567890',
                'Role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            'sellers' => [
                $key => $id,
                'Username' => 'Seller '.$id,
                'Email' => $email,
                'PhoneNumber' => '081234567890',
                'Role' => 'seller',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            'lecturers' => [
                $key => $id,
                'Username' => 'Lecturer '.$id,
                'Email' => $email,
                'PhoneNumber' => '081234567890',
                'Faculty' => 'Uji',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        };
    }
}
