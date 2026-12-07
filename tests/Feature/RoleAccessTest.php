<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_open_seller_or_lecturer_area(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'custom_id' => 'BY9001']);

        $this->actingAs($customer)->get('/seller/dashboard')->assertRedirect(route('customer.dashboard'));
        $this->actingAs($customer)->get('/lecturer/dashboard')->assertRedirect(route('customer.dashboard'));
    }

    public function test_seller_cannot_open_customer_area(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'custom_id' => 'SL9001']);

        $this->actingAs($seller)->get('/customer/dashboard')->assertRedirect(route('seller.dashboard'));
    }

    public function test_lecturer_cannot_open_customer_area(): void
    {
        $lecturer = User::factory()->create(['role' => 'lecturer', 'custom_id' => 'D9001']);

        $this->actingAs($lecturer)->get('/customer/dashboard')->assertRedirect(route('lecturer.dashboard'));
    }

    public function test_each_role_can_open_their_own_area(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'custom_id' => 'BY9002']);
        $this->actingAs($customer)->get('/customer/dashboard')->assertOk();

        $seller = User::factory()->create(['role' => 'seller', 'custom_id' => 'SL9002']);
        $this->actingAs($seller)->get('/seller/dashboard')->assertOk();

        $lecturer = User::factory()->create(['role' => 'lecturer', 'custom_id' => 'D9002']);
        $this->actingAs($lecturer)->get('/lecturer/dashboard')->assertOk();
    }
}
