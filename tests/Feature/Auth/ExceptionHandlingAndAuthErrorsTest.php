<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExceptionHandlingAndAuthErrorsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function makeUser(RoleName $roleName = RoleName::Foreman, array $overrides = []): User
    {
        $roleId = Role::where('name', $roleName->value)->value('id');

        return User::factory()->create(array_merge([
            'role_id' => $roleId,
            'is_active' => true,
        ], $overrides));
    }

    public function test_web_login_shows_specific_indonesian_error_for_unregistered_email(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'tidakada@example.com',
                'password' => 'password',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Email tidak terdaftar. Periksa kembali alamat email Anda.',
            ]);
        $this->assertGuest();
    }

    public function test_web_login_shows_specific_indonesian_error_for_wrong_password(): void
    {
        $user = $this->makeUser();

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'salah-banget',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        $this->assertGuest();
    }

    public function test_web_login_shows_specific_indonesian_error_for_inactive_account(): void
    {
        $user = $this->makeUser(RoleName::Foreman, ['is_active' => false]);

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Super Admin.',
            ]);
        $this->assertGuest();
    }

    public function test_web_login_shows_specific_indonesian_error_for_deleted_account(): void
    {
        $user = $this->makeUser();
        $user->delete();

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Akun Anda telah dihapus. Silakan hubungi Super Admin.',
            ]);
        $this->assertGuest();
    }

    public function test_api_returns_indonesian_messages_for_auth_errors_and_exceptions(): void
    {
        // Unregistered email
        $this->postJson('/api/v1/login', [
            'email' => 'tidakada@example.com',
            'password' => 'password',
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Data yang dikirim tidak valid. Periksa kembali isian Anda.')
            ->assertJsonPath('errors.email.0', 'Email tidak terdaftar. Periksa kembali alamat email Anda.');

        // Deleted user
        $deletedUser = $this->makeUser();
        $deletedUser->delete();

        $this->postJson('/api/v1/login', [
            'email' => $deletedUser->email,
            'password' => 'password',
        ])->assertForbidden()
            ->assertJsonPath('message', 'Akun Anda telah dihapus. Silakan hubungi Super Admin.');

        // 401 unauthenticated
        $this->getJson('/api/v1/user')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Sesi login Anda tidak valid atau sudah kedaluwarsa. Silakan masuk kembali.');

        // 403 forbidden
        Sanctum::actingAs($this->makeUser(RoleName::Foreman));
        $this->getJson('/api/v1/users')
            ->assertForbidden()
            ->assertJsonPath('message', 'Anda tidak memiliki izin untuk melakukan tindakan ini.');

        // 404 not found
        $this->getJson('/api/v1/tidak-ada')
            ->assertNotFound()
            ->assertJsonPath('message', 'Data atau endpoint yang dicari tidak ditemukan.');
    }

    public function test_web_rate_limit_returns_indonesian_message(): void
    {
        $user = $this->makeUser();

        RateLimiter::increment(md5('login'.implode('|', [$user->email, '127.0.0.1'])), amount: 5);

        $response = $this->from(route('login'))
            ->withHeader('X-Inertia', 'true')
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $errorMessage = (string) session('errors')->first('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', $errorMessage);
    }

    public function test_phone_validation_rejects_letters_and_too_short_numbers(): void
    {
        $admin = $this->makeUser(RoleName::SuperAdmin);
        $foremanRoleId = Role::where('name', RoleName::Foreman->value)->value('id');

        Sanctum::actingAs($admin);

        // Letters rejected
        $this->postJson('/api/v1/users', [
            'name' => 'Phone Test Letters',
            'email' => 'phone.letters@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $foremanRoleId,
            'phone' => '0812abc678',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['phone'])
            ->assertJsonPath('errors.phone.0', 'Nomor telepon hanya boleh berisi angka dan simbol +, -, (, ).');

        // Too few digits rejected
        $this->postJson('/api/v1/users', [
            'name' => 'Phone Test Short',
            'email' => 'phone.short@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $foremanRoleId,
            'phone' => '0812',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['phone'])
            ->assertJsonPath('errors.phone.0', 'Nomor telepon minimal harus berisi 7 digit angka.');

        // Valid formatted phone accepted
        $this->postJson('/api/v1/users', [
            'name' => 'Phone Test Valid',
            'email' => 'phone.valid@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $foremanRoleId,
            'phone' => '+62 812-3456-7890',
        ])->assertCreated()
            ->assertJsonPath('data.phone', '+62 812-3456-7890');
    }
}
