<?php

namespace Tests\Feature;

use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Models\TenantSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlatformSubscriptionPaymentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $platformAdmin = User::withoutGlobalScopes()->forceCreate([
            'tenant_id' => null,
            'name' => 'Payments Platform Admin',
            'username' => 'payments-platform-admin',
            'email' => 'payments-platform-admin@example.test',
            'phone' => '01700000031',
            'token_no' => 999031,
            'role' => 'platform_admin',
            'status' => 'active',
            'password' => 'correct-password',
        ]);
        Sanctum::actingAs($platformAdmin, ['platform_admin']);
    }

    public function test_platform_admin_can_add_a_manual_payment_and_renew_the_subscription(): void
    {
        [$tenant, $plan, $subscription] = $this->createExpiredSubscription();

        $response = $this->postJson("/api/platform/tenants/{$tenant->id}/payments", [
            'plan_id' => $plan->id,
            'amount' => 1250,
            'paid_at' => now('Asia/Dhaka')->toDateString(),
            'transaction_id' => 'CASH-RECEIPT-001',
        ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'Complete')
            ->assertJsonPath('data.gateway', 'manual')
            ->assertJsonPath('data.transaction_id', 'CASH-RECEIPT-001');

        $this->assertDatabaseHas('subscription_payments', [
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'plan_id' => $plan->id,
            'amount' => 1250,
            'status' => 'Complete',
            'gateway' => 'manual',
        ]);
        $this->assertDatabaseHas('tenant_subscriptions', [
            'id' => $subscription->id,
            'status' => 'active',
            'plan_id' => $plan->id,
        ]);
        $this->assertTrue($subscription->fresh()->current_period_end->isFuture());
    }

    public function test_platform_admin_can_complete_a_failed_payment_but_cannot_downgrade_completed_payment(): void
    {
        [$tenant, $plan, $subscription] = $this->createExpiredSubscription();
        $payment = SubscriptionPayment::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'plan_id' => $plan->id,
            'amount' => 1000,
            'currency' => 'BDT',
            'transaction_id' => 'FAILED-RECEIPT-001',
            'status' => 'Failed',
            'gateway' => 'sslcommerz',
        ]);

        $this->patchJson("/api/platform/tenants/{$tenant->id}/payments/{$payment->id}", [
            'status' => 'Complete',
        ])
            ->assertOk()
            ->assertJsonPath('data.status', 'Complete');

        $this->patchJson("/api/platform/tenants/{$tenant->id}/payments/{$payment->id}", [
            'status' => 'Failed',
        ])
            ->assertStatus(409)
            ->assertJsonPath('message', 'A completed payment cannot be downgraded.');

        $this->assertDatabaseHas('tenant_subscriptions', [
            'id' => $subscription->id,
            'status' => 'active',
        ]);
    }

    public function test_platform_admin_cannot_update_another_tenants_payment(): void
    {
        [$tenant, $plan, $subscription] = $this->createExpiredSubscription();
        $otherTenant = Tenant::create([
            'name' => 'Other Payment Canteen',
            'slug' => 'other-payment-canteen',
            'status' => 'active',
        ]);
        $otherSubscription = TenantSubscription::create([
            'tenant_id' => $otherTenant->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);
        $payment = SubscriptionPayment::create([
            'tenant_id' => $otherTenant->id,
            'subscription_id' => $otherSubscription->id,
            'plan_id' => $plan->id,
            'amount' => 1000,
            'currency' => 'BDT',
            'transaction_id' => 'OTHER-TENANT-PAYMENT',
            'status' => 'Pending',
            'gateway' => 'sslcommerz',
        ]);

        $this->patchJson("/api/platform/tenants/{$tenant->id}/payments/{$payment->id}", [
            'status' => 'Complete',
        ])->assertNotFound();
    }

    private function createExpiredSubscription(): array
    {
        $tenant = Tenant::create([
            'name' => 'Manual Payment Canteen',
            'slug' => 'manual-payment-canteen',
            'status' => 'active',
        ]);
        $plan = SubscriptionPlan::create([
            'name' => 'Manual Payment Plan',
            'slug' => 'manual-payment-plan',
            'price' => 1000,
            'currency' => 'BDT',
            'interval' => 'monthly',
            'active' => true,
        ]);
        $subscription = TenantSubscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'expired',
            'current_period_end' => now()->subDay(),
        ]);

        return [$tenant, $plan, $subscription];
    }
}
