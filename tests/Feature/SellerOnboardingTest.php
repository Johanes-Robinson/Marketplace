<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SellerOnboardingTest extends TestCase
{
    use RefreshDatabase;

    private function makeSeller(bool $certified, string $id = 'SL9501'): User
    {
        $user = User::factory()->create([
            'role' => 'seller',
            'custom_id' => $id,
        ]);

        DB::table('sellers')->insert([
            'SellerID' => $id,
            'Username' => $user->name,
            'Email' => $user->email,
            'PhoneNumber' => $user->phoneNumber,
            'Role' => 'seller',
            'Certified' => $certified,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($certified) {
            $this->completeRequiredTraining($user);
        }

        return $user;
    }

    private function completeRequiredTraining(User $seller): void
    {
        $lecturer = User::factory()->create([
            'role' => 'lecturer',
            'custom_id' => 'D9600',
        ]);

        DB::table('lecturers')->insert([
            'LecturerID' => $lecturer->custom_id,
            'Username' => $lecturer->name,
            'Email' => $lecturer->email,
            'PhoneNumber' => $lecturer->phoneNumber,
            'Faculty' => 'Business',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (range(1, 10) as $number) {
            $trainingId = 'TR95'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);

            DB::table('trainings')->insert([
                'TrainingID' => $trainingId,
                'LecturerID' => $lecturer->custom_id,
                'Topic' => 'Modul Pelatihan '.$number,
                'Faculty' => 'Business',
                'Locations' => 'Online',
                'Schedule' => now()->addDays($number),
                'Description' => 'Materi pelatihan UMKM.',
                'session_status' => 'closed',
                'closed_at' => now(),
            ]);

            DB::table('registers')->insert([
                'TrainingID' => $trainingId,
                'SellerID' => $seller->custom_id,
                'attendance_status' => 'present',
                'attended_at' => now(),
                'marked_at' => now(),
            ]);
        }
    }

    public function test_seller_must_complete_training_before_opening_shop(): void
    {
        $seller = $this->makeSeller(certified: false);

        $this->actingAs($seller)
            ->get(route('seller.shop.create'))
            ->assertRedirect(route('seller.training.index'))
            ->assertSessionHas('error');

        $this->actingAs($seller)
            ->post(route('seller.shop.store'), [
                'shop_name' => 'Toko Belum Lulus',
                'shop_description' => 'Toko ini tidak boleh dibuat.',
            ])
            ->assertRedirect(route('seller.training.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('shops', 0);
    }

    public function test_uncertified_seller_cannot_bypass_onboarding_via_product_routes(): void
    {
        $seller = $this->makeSeller(certified: false, id: 'SL9502');

        $this->actingAs($seller)
            ->get(route('seller.product.create'))
            ->assertRedirect(route('seller.training.index'));

        $this->actingAs($seller)
            ->get(route('seller.product.index'))
            ->assertRedirect(route('seller.training.index'));
    }

    public function test_certified_seller_can_create_shop(): void
    {
        Storage::fake('public');

        $seller = $this->makeSeller(certified: true, id: 'SL9503');
        $qris = $this->qrisImage();

        $this->actingAs($seller)
            ->get(route('seller.shop.create'))
            ->assertOk()
            ->assertSee('Daftarkan');

        $this->actingAs($seller)
            ->post(route('seller.shop.store'), [
                'shop_name' => 'Toko Lulus Pelatihan',
                'shop_description' => 'Produk lokal karya mahasiswa.',
                'qris' => $qris,
            ])
            ->assertRedirect(route('seller.dashboard'))
            ->assertSessionHas('success');

        $shop = DB::table('shops')->where('SellerID', $seller->custom_id)->first();

        $this->assertNotNull($shop);
        $this->assertNotEmpty($shop->QRISPath);
        Storage::disk('public')->assertExists($shop->QRISPath);
        $this->assertDatabaseHas('shops', [
            'SellerID' => $seller->custom_id,
            'Shopname' => 'Toko Lulus Pelatihan',
        ]);
    }

    public function test_certified_seller_cannot_open_shop_without_qris(): void
    {
        Storage::fake('public');

        $seller = $this->makeSeller(certified: true, id: 'SL9507');

        $this->actingAs($seller)
            ->get(route('seller.shop.create'))
            ->assertOk()
            ->assertSee('QRIS Pembayaran')
            ->assertSee('Wajib diunggah sebagai syarat pembukaan toko');

        $this->actingAs($seller)
            ->post(route('seller.shop.store'), [
                'shop_name' => 'Toko Tanpa QRIS',
                'shop_description' => 'Toko ini tidak boleh dibuka.',
            ])
            ->assertSessionHasErrors('qris');

        $this->assertDatabaseMissing('shops', [
            'SellerID' => $seller->custom_id,
        ]);
    }

    public function test_seller_gets_shop_access_after_completing_ten_training_modules(): void
    {
        $seller = $this->makeSeller(certified: false, id: 'SL9506');

        $lecturer = User::factory()->create([
            'role' => 'lecturer',
            'custom_id' => 'D9601',
        ]);

        DB::table('lecturers')->insert([
            'LecturerID' => $lecturer->custom_id,
            'Username' => $lecturer->name,
            'Email' => $lecturer->email,
            'PhoneNumber' => $lecturer->phoneNumber,
            'Faculty' => 'Business',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (range(1, 10) as $number) {
            DB::table('trainings')->insert([
                'TrainingID' => 'TR96'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'LecturerID' => $lecturer->custom_id,
                'Topic' => 'Modul Pelatihan '.$number,
                'Faculty' => 'Business',
                'Locations' => 'Online',
                'Schedule' => now()->addDays($number),
                'Description' => 'Materi pelatihan UMKM.',
            ]);
        }

        foreach (range(1, 10) as $number) {
            $this->actingAs($seller)->post(route('seller.training.join', 'TR96'.str_pad((string) $number, 2, '0', STR_PAD_LEFT)));
        }

        // Mendaftar saja belum menambah progres.
        $this->assertFalse((bool) DB::table('sellers')->where('SellerID', $seller->custom_id)->value('Certified'));

        $this->actingAs($seller)
            ->get(route('seller.shop.create'))
            ->assertRedirect(route('seller.training.index'));

        foreach (range(1, 9) as $number) {
            $this->actingAs($lecturer)
                ->post(route('lecturer.training.attendance', [
                    'TR96'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                    $seller->custom_id,
                ]), ['attendance_status' => 'present']);
            $this->actingAs($lecturer)
                ->post(route('lecturer.training.close', 'TR96'.str_pad((string) $number, 2, '0', STR_PAD_LEFT)));
        }

        $this->actingAs($lecturer)
            ->post(route('lecturer.training.attendance', ['TR9610', $seller->custom_id]), [
                'attendance_status' => 'absent',
            ]);

        $this->actingAs($lecturer)
            ->post(route('lecturer.training.close', 'TR9610'));

        // Satu peserta tidak hadir tidak dihitung sebagai modul selesai.
        $this->assertFalse((bool) DB::table('sellers')->where('SellerID', $seller->custom_id)->value('Certified'));

        DB::table('trainings')->insert([
            'TrainingID' => 'TR9611',
            'LecturerID' => $lecturer->custom_id,
            'Topic' => 'Modul Pelatihan 11',
            'Faculty' => 'Business',
            'Locations' => 'Online',
            'Schedule' => now()->addDays(11),
            'Description' => 'Materi pelatihan UMKM.',
            'session_status' => 'open',
        ]);

        $this->actingAs($seller)->post(route('seller.training.join', 'TR9611'));
        $this->actingAs($lecturer)
            ->post(route('lecturer.training.attendance', ['TR9611', $seller->custom_id]), [
                'attendance_status' => 'present',
            ]);
        $this->actingAs($lecturer)
            ->post(route('lecturer.training.close', 'TR9611'));

        $this->assertTrue((bool) DB::table('sellers')->where('SellerID', $seller->custom_id)->value('Certified'));

        $this->actingAs($seller)
            ->get(route('seller.shop.create'))
            ->assertOk();
    }

    public function test_dashboard_locks_shop_until_certification_then_invites_seller_to_open_it(): void
    {
        $uncertifiedSeller = $this->makeSeller(certified: false, id: 'SL9504');

        $this->actingAs($uncertifiedSeller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Fitur Terkunci')
            ->assertDontSee('Buka Toko Sekarang');

        $certifiedSeller = $this->makeSeller(certified: true, id: 'SL9505');

        $this->actingAs($certifiedSeller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Toko Belum Aktif')
            ->assertSee('Buka Toko Sekarang');
    }

    private function qrisImage(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'qris.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Y9Zl1sAAAAASUVORK5CYII=')
        );
    }
}
