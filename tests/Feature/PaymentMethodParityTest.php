<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PaymentMethodParityTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Test that mobile clients can retrieve the full, dynamic catalog of payment methods.
     */
    public function test_mobile_retrieves_dynamic_payment_methods_catalog(): void
    {
        $user = User::factory()->create([
            'country' => 'GB', // Use GB to ensure open_banking, apple_pay etc are available
            'currency' => 'GBP',
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('api.payment-methods', ['device' => 'mobile']));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'recommended',
                'all',
                'device_checks',
                'currency',
                'country',
            ]);

        $allSlugs = collect($response->json('all'))->pluck('slug')->toArray();

        // Mobile money, apple pay, etc. should be included in the dynamic list
        $this->assertContains('apple_pay', $allSlugs);
        $this->assertContains('google_pay', $allSlugs);
        $this->assertContains('instant_bank_transfer', $allSlugs);
    }

    /**
     * Test backend validation and dynamic provider resolution for deposit methods.
     */
    public function test_dynamic_payment_method_validation_and_provider_resolution(): void
    {
        $user = User::factory()->create([
            'country' => 'GB',
            'currency' => 'GBP',
        ]);

        // 1. Test depositing with 'apple_pay' resolves provider to 'stripe'
        $responseApplePay = $this->actingAs($user)
            ->postJson(route('deposit'), [
                'amount' => 500,
                'method' => 'apple_pay',
            ]);

        $responseApplePay->assertStatus(200)
            ->assertJson([
                'success' => true,
                'method' => 'apple_pay',
            ]);

        $this->assertDatabaseHas('deposits', [
            'user_id' => $user->id,
            'amount_minor' => 50000,
            'provider' => 'Stripe',
        ]);

        // 2. Test depositing with 'mobile_money' resolves provider to 'fake' (as it supports '*' globally)
        $responseMobileMoney = $this->actingAs($user)
            ->postJson(route('deposit'), [
                'amount' => 1000,
                'method' => 'mobile_money',
            ]);

        $responseMobileMoney->assertStatus(200)
            ->assertJson([
                'success' => true,
                'method' => 'mobile_money',
            ]);

        $this->assertDatabaseHas('deposits', [
            'user_id' => $user->id,
            'amount_minor' => 100000,
            'provider' => 'Fake (Development)',
        ]);
    }
}
