<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LocalImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function makeCertifiedSeller(): User
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'custom_id' => 'SL9701',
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
            'ShopID' => 'SHP9701',
            'Shopname' => 'Toko Gambar Lokal',
            'SellerID' => $seller->custom_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $lecturer = User::factory()->create([
            'role' => 'lecturer',
            'custom_id' => 'D9701',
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
            $trainingId = 'TR97'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);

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

        return $seller;
    }

    public function test_uploaded_product_image_is_stored_and_served_from_media_route(): void
    {
        $seller = $this->makeCertifiedSeller();
        $image = UploadedFile::fake()->createWithContent(
            'produk-lokal.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Y9Zl1sAAAAASUVORK5CYII=')
        );

        $this->actingAs($seller)
            ->post(route('seller.product.store'), [
                'name' => 'Produk Bergambar',
                'price' => 50000,
                'category' => 'Kuliner',
                'description' => 'Produk dengan gambar lokal.',
                'stock' => 5,
                'product_image' => $image,
            ])
            ->assertRedirect(route('seller.dashboard'))
            ->assertSessionHas('success');

        $imagePath = DB::table('product_catalogs')->value('PictureURL');

        $this->assertIsString($imagePath);
        $this->assertStringStartsWith('products/', $imagePath);
        Storage::disk('public')->assertExists($imagePath);

        $imageUrl = Media::url($imagePath);

        $this->assertStringStartsWith('/media/products/', $imageUrl);

        $this->actingAs($seller)
            ->get(route('seller.product.index'))
            ->assertOk()
            ->assertSee($imageUrl, false);

        $this->get($imageUrl)
            ->assertOk()
            ->assertHeader('content-type', 'image/png');
    }

    public function test_legacy_storage_path_uses_media_route_and_external_urls_are_preserved(): void
    {
        $this->assertSame('/media/products/gambar-lama.png', Media::url('storage/products/gambar-lama.png'));
        $this->assertSame('/media/profile_photos/avatar.png', Media::url('/storage/profile_photos/avatar.png'));
        $this->assertSame('https://example.com/foto.png', Media::url('https://example.com/foto.png'));
    }

    public function test_media_route_rejects_missing_or_non_image_files(): void
    {
        Storage::disk('public')->put('products/not-an-image.txt', 'plain text');

        $this->get('/media/products/not-there.png')->assertNotFound();
        $this->get('/media/products/not-an-image.txt')->assertNotFound();
    }
}
