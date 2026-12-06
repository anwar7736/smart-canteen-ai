<?php

namespace App\Http\Controllers;

use App\Mail\PasswordUpdateMail;
use App\Mail\VerificationMail;
use App\Models\OTPModel;
use App\Models\User;
use App\Tenancy\TenantContext;
use App\Tenancy\TenantScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function EmailVerification(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $user = User::where('email', $validated['email'])->first();

        if ($user) {
            $this->sendPasswordResetFor($user);
        }

        return 1;
    }

    public function PlatformEmailVerification(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $configuredEmail = $this->configuredPlatformEmail($validated['email']);
        if ($configuredEmail !== null) {
            $this->sendPasswordResetForEmail($configuredEmail, 'Platform Admin');
        }

        return 1;
    }

    public function sendPasswordResetFor(User $user): void
    {
        $this->sendPasswordResetForEmail($user->email, $user->name);
    }

    private function sendPasswordResetForEmail(string $email, string $name): void
    {
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(5);

        OTPModel::where('email', $email)->delete();
        OTPModel::create([
            'email' => $email,
            'otp' => Hash::make($otp),
            'time' => now()->format('H:i:s'),
            'date' => now()->toDateString(),
            'expires_at' => $expiresAt,
        ]);

        Mail::to($email)->send(new VerificationMail([
            'name' => $name,
            'otp' => $otp,
        ]));
    }

    public function GetOTPExpiration(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $otp = OTPModel::where('email', $validated['email'])
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        return $otp ? max(0, $otp->expires_at->getTimestamp() - now()->getTimestamp()) : -1;
    }

    public function PlatformGetOTPExpiration(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $configuredEmail = $this->configuredPlatformEmail($validated['email']);
        if ($configuredEmail === null) {
            return -1;
        }

        return $this->otpExpirationFor($configuredEmail);
    }

    public function OTPVerification(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        return $this->verifyOneTimeCode($validated['email'], $validated['otp']);
    }

    public function PlatformOTPVerification(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $configuredEmail = $this->configuredPlatformEmail($validated['email']);
        if ($configuredEmail === null) {
            return response()->json(['message' => 'The verification code is invalid or expired.'], 422);
        }

        return $this->verifyOneTimeCode($configuredEmail, $validated['otp']);
    }

    private function verifyOneTimeCode(string $email, string $code): array|JsonResponse
    {
        $otp = OTPModel::where('email', $email)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (!$otp || !Hash::check($code, $otp->otp)) {
            return response()->json(['message' => 'The verification code is invalid or expired.'], 422);
        }

        $resetToken = Str::random(64);
        $otp->forceFill([
            'verified_at' => now(),
            'reset_token_hash' => hash('sha256', $resetToken),
        ])->save();

        return ['reset_token' => $resetToken];
    }

    public function ResetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'reset_token' => ['required', 'string', 'size:64'],
        ]);

        return $this->completePasswordReset($validated, false);
    }

    public function PlatformResetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'reset_token' => ['required', 'string', 'size:64'],
        ]);

        $configuredEmail = $this->configuredPlatformEmail($validated['email']);
        if ($configuredEmail === null) {
            return response()->json(['message' => 'The password reset request is invalid or expired.'], 422);
        }

        $validated['email'] = $configuredEmail;
        return $this->completePasswordReset($validated, true);
    }

    private function completePasswordReset(array $validated, bool $platformAdminOnly): int|JsonResponse
    {
        $otp = OTPModel::where('email', $validated['email'])
            ->where('reset_token_hash', hash('sha256', $validated['reset_token']))
            ->whereNotNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        $user = null;
        if ($otp && $platformAdminOnly) {
            $user = $this->findOrCreatePlatformAdmin($validated['email']);
        } elseif ($otp) {
            $user = User::where('email', $validated['email'])->first();
        }

        if (!$otp || !$user) {
            return response()->json(['message' => 'The password reset request is invalid or expired.'], 422);
        }

        DB::transaction(function () use ($otp, $user, $validated, $platformAdminOnly) {
            $updates = ['password' => Hash::make($validated['password'])];
            if ($platformAdminOnly) {
                $updates['platform_password_reset_at'] = now();
            }
            $user->forceFill($updates)->save();
            $user->tokens()->delete();
            OTPModel::where('email', $user->email)->delete();
        });

        Mail::to($user->email)->send(new PasswordUpdateMail($user->name));

        return 1;
    }

    private function otpExpirationFor(string $email): int
    {
        $otp = OTPModel::where('email', $email)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        return $otp ? max(0, $otp->expires_at->getTimestamp() - now()->getTimestamp()) : -1;
    }

    private function configuredPlatformEmail(string $email): ?string
    {
        $configuredEmail = trim((string) config('platform.admin_email'));

        return $configuredEmail !== ''
            && hash_equals(strtolower($configuredEmail), strtolower(trim($email)))
            ? $configuredEmail
            : null;
    }

    private function findOrCreatePlatformAdmin(string $email): ?User
    {
        $admin = User::withoutGlobalScope(TenantScope::class)
            ->whereNull('tenant_id')
            ->where('email', $email)
            ->first();

        if ($admin) {
            return $admin->role === 'platform_admin' && $admin->status === 'active' ? $admin : null;
        }

        $tenantContext = app(TenantContext::class);
        $tenant = $tenantContext->tenant();
        $wasPlatformContext = $tenantContext->isPlatformContext();
        $tenantContext->setPlatformContext();

        try {
            return User::create([
                'tenant_id' => null,
                'name' => 'Platform Admin',
                'username' => $email,
                'email' => $email,
                'phone' => 'platform-'.Str::uuid(),
                'token_no' => random_int(111111, 999999),
                'role' => 'platform_admin',
                'status' => 'active',
                'password' => Hash::make(Str::random(64)),
            ]);
        } finally {
            if ($tenant) {
                $tenantContext->set($tenant);
            } elseif ($wasPlatformContext) {
                $tenantContext->setPlatformContext();
            } else {
                $tenantContext->clear();
            }
        }
    }

    public function ChangePassword(Request $request)
    {
        $validated = $request->validate([
            'oldpass' => ['required', 'string', 'max:255'],
            'newpass' => ['required', 'string', 'min:8', 'max:255'],
        ]);
        $user = $request->user();

        if (!$user || !Hash::check($validated['oldpass'], $user->password)) {
            return response()->json(['message' => 'The current password is incorrect.'], 422);
        }

        $user->forceFill(['password' => Hash::make($validated['newpass'])])->save();
        $user->tokens()->delete();

        Mail::to($user->email)->send(new PasswordUpdateMail($user->name));

        return 1;
    }
}
