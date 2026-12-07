<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CheckoutStockTest extends TestCase
{
    use RefreshDatabase;

    private function makeCheckout(int $requestedQuantity, int $availableStock): User
    {
        $buyer = User::factory()->create([
            'role' => 'customer',
            'custom_id' => 'BY8801',
            'email' => 'buyer8801@example.test',
        ]);

        DB::table('buyers')->insert([
            'BuyerID' => $buyer->custom_id,
            'Username' => $buyer->name,
            'Email' => $buyer->email,
            'PhoneNumber' => $buyer->phoneNumber,
            'Role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $seller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => 'SL8801',
        ]);

        DB::table('sellers')->insert([
            'SellerID' => $seller->custom_id,
            'Username' => $seller->name,
            'Email' => $seller->email,
            'PhoneNumber' => $seller->phoneNumber,
            'Role' => 'seller',
            'Certified' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('shops')->insert([
            'ShopID' => 'SHP8801',
            'Shopname' => 'Toko Stok',
            'SellerID' => $seller->custom_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('product_catalogs')->insert([
            'ProductID' => 'PRD8801',
            'Productname' => 'Produk Stok Terbatas',
            'ProductDescription' => 'Produk untuk pengujian checkout.',
            'ProductCategory' => 'Kuliner',
            'ShopID' => 'SHP8801',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('product_supplies')->insert([
            'ProductID' => 'PRD8801',
            'ShopID' => 'SHP8801',
            'Price' => 25000,
            'Quantity' => $availableStock,
        ]);

        DB::table('carts')->insert([
            'CartID' => 'CRT8801',
            'ProductID' => 'PRD8801',
            'BuyerID' => $buyer->custom_id,
            'Quantity' => $requestedQuantity,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $buyer;
    }

    private function checkoutPayload(): array
    {
        return [
            'nama_lengkap' => 'Buyer Stok',
            'nomor_wa' => '081234567890',
            'alamat' => 'Jakarta',
        ];
    }

    public function test_checkout_is_rejected_when_cart_quantity_exceeds_stock(): void
    {
        $buyer = $this->makeCheckout(requestedQuantity: 3, availableStock: 2);

        $this->actingAs($buyer)
            ->from(route('checkout.index'))
            ->post(route('checkout.process'), $this->checkoutPayload())
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('error', function (string $message) {
                return str_contains($message, 'Stok "Produk Stok Terbatas" tidak mencukupi')
                    && str_contains($message, 'Tersedia 2 item')
                    && str_contains($message, 'diminta 3 item');
            });

        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseHas('product_supplies', [
            'ProductID' => 'PRD8801',
            'ShopID' => 'SHP8801',
            'Quantity' => 2,
        ]);
        $this->assertDatabaseHas('carts', [
            'CartID' => 'CRT8801',
            'Quantity' => 3,
        ]);

        $this->actingAs($buyer)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Stok Tidak Mencukupi')
            ->assertSee('diminta 3, tersedia 2');
    }

    public function test_checkout_succeeds_when_quantity_matches_available_stock(): void
    {
        $buyer = $this->makeCheckout(requestedQuantity: 2, availableStock: 2);

        $this->actingAs($buyer)
            ->post(route('checkout.process'), $this->checkoutPayload())
            ->assertRedirect();

        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseHas('transactions', [
            'buyerID' => $buyer->custom_id,
            'product_id' => 'PRD8801',
            'quantity' => 2,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('product_supplies', [
            'ProductID' => 'PRD8801',
            'ShopID' => 'SHP8801',
            'Quantity' => 0,
        ]);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_checkout_validation_reasons_are_visible(): void
    {
        $buyer = $this->makeCheckout(requestedQuantity: 1, availableStock: 2);

        $this->actingAs($buyer)
            ->from(route('checkout.index'))
            ->followingRedirects()
            ->post(route('checkout.process'), [
                'nama_lengkap' => '',
                'nomor_wa' => '',
                'alamat' => '',
            ])
            ->assertOk()
            ->assertSee('Data belum dapat diproses')
            ->assertSee('Nama lengkap wajib diisi.')
            ->assertSee('Nomor WhatsApp wajib diisi.')
            ->assertSee('Alamat wajib diisi.');
    }
}
