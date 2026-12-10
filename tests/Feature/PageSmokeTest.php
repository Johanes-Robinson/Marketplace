<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
    }

    public function test_customer_pages_render(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'custom_id' => 'BY9101']);

        $this->actingAs($customer)->get('/customer/dashboard')->assertOk();
        $this->actingAs($customer)->get('/customer/products')->assertOk();
        $this->actingAs($customer)->get('/customer/cart')->assertOk();
        $this->actingAs($customer)->get('/customer/profile')->assertOk();
        $this->actingAs($customer)->get('/customer/profile/edit')->assertOk();
        $this->actingAs($customer)->get('/profile')->assertOk();
        $this->actingAs($customer)->get('/confirm-password')->assertOk();
    }

    public function test_seller_and_lecturer_pages_render(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'custom_id' => 'SL9101']);

        $this->actingAs($seller)->get('/seller/dashboard')->assertOk();
        $this->actingAs($seller)->get('/seller/training')->assertOk();
        $this->actingAs($seller)->get('/seller/profile')->assertOk();

        $lecturer = User::factory()->create(['role' => 'lecturer', 'custom_id' => 'D9101']);

        $this->actingAs($lecturer)->get('/lecturer/dashboard')->assertOk();
        $this->actingAs($lecturer)->get('/lecturer/profile')->assertOk();
    }

    public function test_verify_email_page_renders_for_unverified_user(): void
    {
        $user = User::factory()->unverified()->create(['role' => 'customer', 'custom_id' => 'BY9102']);

        $this->actingAs($user)->get('/verify-email')->assertOk();
    }

    public function test_pages_use_the_vite_asset_pipeline_not_a_cdn(): void
    {
        $html = $this->get('/')->getContent();
        $layout = file_get_contents(resource_path('views/layouts/head.blade.php'));

        $this->assertStringNotContainsString('cdn.tailwindcss.com', $html);
        $this->assertStringNotContainsString('unpkg.com/alpinejs', $html);
        $this->assertStringContainsString(
            "@vite(['resources/css/app.css', 'resources/js/app.js'])",
            $layout,
            'Layout utama harus memakai pipeline Vite.'
        );
    }
}
