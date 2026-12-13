<?php

namespace App\Services;

use App\Models\PlatformIntegrationSetting;
use Illuminate\Support\Facades\Crypt;

class SslCommerzConfiguration
{
    public function get(): array
    {
        $settings = PlatformIntegrationSetting::query()->find(1);
        if ($settings === null || !$settings->sslcommerz_settings_configured) {
            return [
                'source' => 'environment',
                'configured' => false,
                'store_id' => config('sslcommerz.apiCredentials.store_id'),
                'store_password' => config('sslcommerz.apiCredentials.store_password'),
            ];
        }

        return [
            'source' => 'platform',
            'configured' => true,
            'store_id' => $settings->sslcommerz_store_id,
            'store_password' => $settings->sslcommerz_store_password !== null
                ? Crypt::decryptString($settings->sslcommerz_store_password)
                : null,
        ];
    }

    public function isEnabled(?array $configuration = null): bool
    {
        $configuration ??= $this->get();

        return is_string($configuration['store_id'] ?? null)
            && trim($configuration['store_id']) !== ''
            && is_string($configuration['store_password'] ?? null)
            && $configuration['store_password'] !== '';
    }

    public function save(
        ?string $storeId,
        ?string $storePassword,
        bool $useEnvironmentSettings
    ): array {
        if ($useEnvironmentSettings) {
            PlatformIntegrationSetting::query()->updateOrCreate(
                ['id' => 1],
                [
                    'sslcommerz_settings_configured' => false,
                    'sslcommerz_store_id' => null,
                    'sslcommerz_store_password' => null,
                ]
            );

            return $this->get();
        }

        $current = PlatformIntegrationSetting::query()->find(1);
        $currentPassword = $current?->sslcommerz_settings_configured
            && $current->sslcommerz_store_password !== null
            ? Crypt::decryptString($current->sslcommerz_store_password)
            : null;
        $effectivePassword = is_string($storePassword) && $storePassword !== ''
            ? $storePassword
            : $currentPassword;

        PlatformIntegrationSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'sslcommerz_settings_configured' => true,
                'sslcommerz_store_id' => filled($storeId) ? trim($storeId) : null,
                'sslcommerz_store_password' => is_string($effectivePassword) && $effectivePassword !== ''
                    ? Crypt::encryptString($effectivePassword)
                    : null,
            ]
        );

        return $this->get();
    }
}
