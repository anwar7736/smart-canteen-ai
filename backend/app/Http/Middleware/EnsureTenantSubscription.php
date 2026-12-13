<?php

namespace App\Http\Middleware;

use App\Models\TenantSubscription;
use App\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantSubscription
{
    public const EXPIRED_MESSAGE = 'This canteen subscription is expired. Renew the plan to continue.';

    private const MUTATING_LEGACY_GET_ACTIONS = [
        'DeleteTodayOrderedMeal',
        'RestoreTodayOrderedMeal',
        'SetUnreadStatus',
        'SetReadStatus',
        'DeleteDailyBazarCost',
        'DeleteMember',
        'DeleteNotification',
    ];

    private const READ_ONLY_POST_ACTIONS = [
        'PaymentDetailsFilterByDate',
        'GetMealFilterByDate',
        'GetMonthlyStatementByKey',
        'GetAllPaymentByDate',
        'GetBazarCostByDate',
        'GetMealByFilter',
        'generate',
        'diagnose',
        'status',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = app(TenantContext::class)->id();
        $subscription = $tenantId === null
            ? null
            : TenantSubscription::query()
                ->where('tenant_id', $tenantId)
                ->latest('id')
                ->first();

        $periodEnd = $subscription?->status === 'trialing'
            ? ($subscription->trial_ends_at ?? $subscription->current_period_end)
            : $subscription?->current_period_end;
        $allowedStatuses = ['active', 'trialing', 'canceled'];
        $expired = (
            !$subscription ||
            !in_array($subscription->status, $allowedStatuses, true) ||
            ($periodEnd && $periodEnd->isPast())
        );

        if ($expired && $this->isReadOnlyRequest($request)) {
            return $next($request);
        }

        if ($expired) {
            return response()->json([
                'message' => self::EXPIRED_MESSAGE,
                'code' => 'subscription_expired',
            ], 402);
        }

        return $next($request);
    }

    private function isReadOnlyRequest(Request $request): bool
    {
        $action = $request->route()?->getActionMethod();
        if (
            in_array($action, ['logout', 'ChangePassword'], true)
            || ($request->isMethod('POST') && $request->is('api/logout'))
        ) {
            return true;
        }
        if (in_array($action, self::MUTATING_LEGACY_GET_ACTIONS, true)) {
            return false;
        }
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return true;
        }

        return $request->isMethod('POST')
            && in_array($action, self::READ_ONLY_POST_ACTIONS, true);
    }
}
