<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    /**
     * Authenticate an API user and issue an expiring Sanctum token.
     *
     * @return array{user: User, token: string, expires_at: string|null}
     *
     * @throws ValidationException
     * @throws AuthorizationException
     */
    public function login(string $email, string $password, string $deviceName = 'api'): array
    {
        $user = User::withTrashed()
            ->with(['role', 'division'])
            ->where('email', mb_strtolower(trim($email)))
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['Email tidak terdaftar. Periksa kembali alamat email Anda.'],
            ]);
        }

        if ($user->trashed()) {
            throw new AuthorizationException('Akun Anda telah dihapus. Silakan hubungi Super Admin.');
        }

        if (! $user->is_active) {
            throw new AuthorizationException('Akun Anda sedang dinonaktifkan. Silakan hubungi Super Admin.');
        }

        if (! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kata sandi yang Anda masukkan salah.'],
            ]);
        }

        if ($user->hasEnabledTwoFactorAuthentication()) {
            throw new AuthorizationException('Akun ini memerlukan autentikasi dua faktor; API belum mendukung challenge MFA.');
        }

        $expirationMinutes = config('sanctum.expiration');
        $expiresAt = is_numeric($expirationMinutes)
            ? now()->addMinutes((int) $expirationMinutes)
            : null;

        $user->forceFill(['last_login_at' => now()])->save();

        $token = $user->createToken($deviceName, ['*'], $expiresAt);

        return [
            'user' => $user,
            'token' => $token->plainTextToken,
            'expires_at' => $expiresAt?->toIso8601String(),
        ];
    }

    /**
     * Revoke the user's current Sanctum access token.
     */
    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }
}
