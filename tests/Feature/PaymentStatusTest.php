<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    private function paymentProof(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'bukti-transfer.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Y9Zl1sAAAAASUVORK5CYII=')
        );
    }

    private function makeBuyer(string $id, string $email): User
    {
        $buyer = User::factory()->create([
            'role' => 'customer',
            'custom_id' => $id,
            'email' => $email,
        ]);

        DB::table('buyers')->insert([
            'BuyerID' => $id,
            'Username' => $buyer->name,
            'Email' => $email,
            'PhoneNumber' => $buyer->phoneNumber,
            'Role' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $buyer;
    }

    private function makeOrder(User $buyer, string $status = 'pending'): User
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => 'SL9001',
        ]);

        DB::table('sellers')->insert([
            'SellerID' => $seller->custom_id,
            'Username' => $seller->name,
            'Email' => $seller->email,
            'PhoneNumber' => $seller->phoneNumber,
            'Role' => 'seller',
            'Certified' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('shops')->insert([
            'ShopID' => 'SHP9001',
            'Shopname' => 'Toko Pembayaran',
            'SellerID' => $seller->custom_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('product_catalogs')->insert([
            'ProductID' => 'PRD9001',
            'Productname' => 'Produk Uji Pembayaran',
            'ProductDescription' => 'Produk untuk pengujian status.',
            'ProductCategory' => 'Kuliner',
            'ShopID' => 'SHP9001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('transactions')->insert([
            'transactionID' => 'TRX20261104000101',
            'order_id' => 'TRX202611040001',
            'product_id' => 'PRD9001',
            'buyerID' => $buyer->custom_id,
            'SellerID' => $seller->custom_id,
            'quantity' => 2,
            'total_price' => 52000,
            'status' => $status,
            'created_at' => now()->toDateString(),
        ]);

        return $seller;
    }

    public function test_buyer_can_check_pending_payment_status(): void
    {
        $buyer = $this->makeBuyer('BY9001', 'buyer9001@example.test');
        $this->makeOrder($buyer);

        $this->actingAs($buyer)
            ->get(route('payment.status', ['id' => 'TRX202611040001']))
            ->assertOk()
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('TRX202611040001')
            ->assertSee('Rp 52.000')
            ->assertSee('Lanjut ke Pembayaran');
    }

    public function test_buyer_upload_waits_for_seller_and_seller_can_approve_payment(): void
    {
        $buyer = $this->makeBuyer('BY9002', 'buyer9002@example.test');
        $seller = $this->makeOrder($buyer);

        $this->actingAs($buyer)
            ->post(route('payment.finish', ['id' => 'TRX202611040001']), [
                'payment_proof' => $this->paymentProof(),
            ])
            ->assertRedirect(route('payment.status', ['id' => 'TRX202611040001']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'TRX202611040001',
            'status' => 'pending',
            'payment_proof_status' => 'submitted',
        ]);

        $proofPath = DB::table('transactions')
            ->where('order_id', 'TRX202611040001')
            ->value('payment_proof_path');
        $this->assertIsString($proofPath);
        Storage::disk('local')->assertExists($proofPath);

        $this->assertSame(
            1,
            DB::table('notifications')
                ->where('notifiable_id', 'SL9001')
                ->where('type', 'App\\Notifications\\PaymentProofSubmitted')
                ->count()
        );

        $this->actingAs($buyer)
            ->get(route('payment.status', ['id' => 'TRX202611040001']))
            ->assertOk()
            ->assertSee('Menunggu Konfirmasi Seller')
            ->assertDontSee('Pembayaran Selesai');

        $this->actingAs($seller)
            ->get(route('seller.payments'))
            ->assertOk()
            ->assertSee('Bukti Transfer Customer')
            ->assertSee('TRX202611040001')
            ->assertSee('Lihat Bukti Transfer')
            ->assertSee('Sudah Dibayar')
            ->assertSee('Belum Valid');

        $this->actingAs($seller)
            ->get(route('payment.proof', ['id' => 'TRX202611040001']))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');

        $this->actingAs($seller)
            ->post(route('seller.payments.review', ['id' => 'TRX202611040001']), [
                'decision' => 'approve',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'TRX202611040001',
            'SellerID' => $seller->custom_id,
            'status' => 'completed',
            'payment_proof_status' => 'approved',
            'payment_confirmed_by' => $seller->custom_id,
        ]);

        $this->actingAs($buyer)
            ->get(route('payment.status', ['id' => 'TRX202611040001']))
            ->assertOk()
            ->assertSee('Pembayaran Selesai')
            ->assertSee('Seller sudah menerima');

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $buyer->custom_id,
            'type' => 'App\\Notifications\\PaymentApproved',
        ]);

        $this->actingAs($seller)
            ->post(route('seller.payments.review', ['id' => 'TRX202611040001']), [
                'decision' => 'approve',
            ])
            ->assertSessionHas('error');
    }

    public function test_seller_can_reject_proof_and_buyer_can_upload_again(): void
    {
        $buyer = $this->makeBuyer('BY9005', 'buyer9005@example.test');
        $seller = $this->makeOrder($buyer);

        $this->actingAs($buyer)->post(route('payment.finish', ['id' => 'TRX202611040001']), [
            'payment_proof' => $this->paymentProof(),
        ]);

        $this->actingAs($seller)
            ->post(route('seller.payments.review', ['id' => 'TRX202611040001']), [
                'decision' => 'reject',
                'rejection_reason' => 'Nominal transfer belum sesuai.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'TRX202611040001',
            'status' => 'pending',
            'payment_proof_status' => 'rejected',
            'payment_rejection_reason' => 'Nominal transfer belum sesuai.',
        ]);

        $this->actingAs($buyer)
            ->get(route('payment.status', ['id' => 'TRX202611040001']))
            ->assertOk()
            ->assertSee('Bukti Pembayaran Belum Valid')
            ->assertSee('Nominal transfer belum sesuai.')
            ->assertSee('Upload Ulang Bukti');

        $this->actingAs($buyer)
            ->get(route('payment.page', ['id' => 'TRX202611040001']))
            ->assertOk()
            ->assertSee('Bukti Perlu Diperbaiki');

        $this->actingAs($buyer)->post(route('payment.finish', ['id' => 'TRX202611040001']), [
            'payment_proof' => $this->paymentProof(),
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'TRX202611040001',
            'status' => 'pending',
            'payment_proof_status' => 'submitted',
            'payment_rejection_reason' => null,
        ]);
    }

    public function test_other_buyer_cannot_check_or_finish_someone_elses_payment(): void
    {
        $buyer = $this->makeBuyer('BY9003', 'buyer9003@example.test');
        $otherBuyer = $this->makeBuyer('BY9004', 'buyer9004@example.test');
        $this->makeOrder($buyer);

        $this->actingAs($otherBuyer)
            ->get(route('payment.status', ['id' => 'TRX202611040001']))
            ->assertNotFound();

        $this->actingAs($otherBuyer)
            ->post(route('payment.finish', ['id' => 'TRX202611040001']))
            ->assertNotFound();

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'TRX202611040001',
            'status' => 'pending',
        ]);
    }

    public function test_only_seller_for_the_order_can_review_payment_proof(): void
    {
        $buyer = $this->makeBuyer('BY9006', 'buyer9006@example.test');
        $this->makeOrder($buyer);

        $this->actingAs($buyer)->post(route('payment.finish', ['id' => 'TRX202611040001']), [
            'payment_proof' => $this->paymentProof(),
        ]);

        $this->actingAs($buyer)
            ->post(route('seller.payments.review', ['id' => 'TRX202611040001']), [
                'decision' => 'approve',
            ])
            ->assertRedirect(route('customer.dashboard'));

        $otherSeller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => 'SL9007',
        ]);

        $this->actingAs($otherSeller)
            ->post(route('seller.payments.review', ['id' => 'TRX202611040001']), [
                'decision' => 'approve',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'TRX202611040001',
            'status' => 'pending',
            'payment_proof_status' => 'submitted',
        ]);
    }
}
