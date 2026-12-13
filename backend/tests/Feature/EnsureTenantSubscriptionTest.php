<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureTenantSubscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Models\TenantSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EnsureTenantSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_subscription_keeps_data_readable_and_blocks_writes_with_one_message(): void
    {
        [$tenant] = $this->createExpiredTenantAdmin();

        $this->withHeader('X-Tenant-Slug', $tenant->slug)
            ->getJson('/api/tenant/meal-menus')
            ->assertOk();

        $this->withHeader('X-Tenant-Slug', $tenant->slug)
            ->postJson('/api/tenant/meal-menus', [])
            ->assertStatus(402)
            ->assertExactJson([
                'message' => EnsureTenantSubscription::EXPIRED_MESSAGE,
                'code' => 'subscription_expired',
            ]);
    }

    public function test_expired_subscription_blocks_legacy_mutating_get_routes(): void
    {
        [$tenant] = $this->createExpiredTenantAdmin();

        $this->withHeader('X-Tenant-Slug', $tenant->slug)
            ->getJson('/api/DeleteDailyBazarCost/999999')
            ->assertStatus(402)
            ->assertExactJson([
                'message' => EnsureTenantSubscription::EXPIRED_MESSAGE,
                'code' => 'subscription_expired',
            ]);
    }

    public function test_expired_subscription_does_not_block_logout(): void
    {
        [$tenant] = $this->createExpiredTenantAdmin();

        $this->withHeader('X-Tenant-Slug', $tenant->slug)
            ->postJson('/api/logout')
            ->assertOk();
    }

    private function createExpiredTenantAdmin(): array
    {
        $tenant = Tenant::create([
            'name' => 'Expired Canteen',
            'slug' => 'expired-canteen',
            'status' => 'active',
        ]);
        $plan = SubscriptionPlan::create([
            'name' => 'Expired Plan',
            'slug' => 'expired-plan',
            'price' => 1000,
            'currency' => 'BDT',
            'interval' => 'monthly',
            'active' => true,
        ]);
        TenantSubscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'current_period_end' => now()->subDay(),
        ]);
        $admin = User::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Expired Admin',
            'username' => 'expired-admin',
            'email' => 'expired-admin@example.test',
            'phone' => '01700000011',
            'token_no' => 999011,
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('test-password'),
        ]);
        Sanctum::actingAs($admin, ['admin']);

        return [$tenant, $admin];
    }
}
