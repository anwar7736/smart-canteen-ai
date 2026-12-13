<?php

namespace App\Billing;

use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Models\TenantSubscription;
use App\Tenancy\TenantScope;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CompleteSubscriptionPayment
{
    public function complete(
        SubscriptionPayment $payment,
        ?Carbon $paidAt = null,
        bool $allowPreviouslyFailed = false,
    ): string
    {
        return DB::transaction(function () use ($payment, $paidAt, $allowPreviouslyFailed) {
            $lockedPayment = SubscriptionPayment::withoutGlobalScope(TenantScope::class)
                ->whereKey($payment->getKey())
                ->lockForUpdate()
                ->first();
            if (!$lockedPayment) {
                return 'invalid';
            }
            if ($lockedPayment->status === 'Complete') {
                return 'already_completed';
            }
            if ($lockedPayment->status !== 'Pending'
                && !($allowPreviouslyFailed && in_array($lockedPayment->status, ['Failed', 'Canceled'], true))) {
                return 'validation_failed';
            }

            $tenant = Tenant::query()->find($lockedPayment->tenant_id);
            $plan = SubscriptionPlan::query()->find($lockedPayment->plan_id);
            $subscription = TenantSubscription::query()
                ->whereKey($lockedPayment->subscription_id)
                ->where('tenant_id', $lockedPayment->tenant_id)
                ->lockForUpdate()
                ->first();
            if (!$tenant || !$plan || !$subscription) {
                return 'invalid';
            }

            $periodStart = $subscription->current_period_end &&
                $subscription->current_period_end->isFuture()
                ? $subscription->current_period_end
                : now();
            $periodEnd = $plan->interval === 'yearly'
                ? $periodStart->copy()->addYear()
                : $periodStart->copy()->addMonth();
            $paidAt ??= now();

            $lockedPayment->update([
                'status' => 'Complete',
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'paid_at' => $paidAt,
            ]);
            $subscription->update([
                'plan_id' => $plan->getKey(),
                'status' => 'active',
                'starts_at' => $subscription->starts_at ?: $periodStart,
                'current_period_start' => $periodStart,
                'current_period_end' => $periodEnd,
                'trial_ends_at' => null,
                'canceled_at' => null,
                'gateway' => $lockedPayment->gateway,
            ]);

            return 'completed';
        });
    }
}
