<?php

namespace App\Providers;

use App\Enums\RoleName;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Policies\VerificationPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimiting();
        $this->configureEventListeners();
        $this->configureAuthorization();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api-login', function (Request $request) {
            $email = Str::transliterate(Str::lower((string) $request->input('email')));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });
    }

    protected function configureEventListeners(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->save();
            }
        });
    }

    protected function configureAuthorization(): void
    {
        Gate::policy(User::class, UserPolicy::class);

        $isActiveWithRole = static fn (User $user): bool => $user->is_active && $user->role !== null;

        $hasAnyRole = static fn (User $user, array $roles): bool => $isActiveWithRole($user)
            && in_array($user->role->name, array_map(fn (RoleName $role) => $role->value, $roles), true);

        $allRoles = RoleName::cases();
        $kytAndFireViewRoles = [
            RoleName::SuperAdmin,
            RoleName::She,
            RoleName::Manager,
            RoleName::PlantHead,
        ];
        $manageRoles = [
            RoleName::SuperAdmin,
            RoleName::She,
        ];

        // IBPR placeholder abilities
        foreach (['viewAny', 'view', 'create', 'update'] as $action) {
            Gate::define("ibpr.{$action}", fn (User $user): bool => $hasAnyRole($user, $allRoles));
        }
        Gate::define('ibpr.delete', fn (User $user): bool => $hasAnyRole($user, [RoleName::SuperAdmin]));

        // Temuan (patrol finding) placeholder abilities
        foreach (['viewAny', 'view', 'create', 'update'] as $action) {
            Gate::define("finding.{$action}", fn (User $user): bool => $hasAnyRole($user, $allRoles));
        }
        Gate::define('finding.delete', fn (User $user): bool => $hasAnyRole($user, $manageRoles));

        // KYT placeholder abilities (hidden from foreman & supervisor)
        foreach (['viewAny', 'view'] as $action) {
            Gate::define("kyt.{$action}", fn (User $user): bool => $hasAnyRole($user, $kytAndFireViewRoles));
        }
        foreach (['create', 'update', 'delete'] as $action) {
            Gate::define("kyt.{$action}", fn (User $user): bool => $hasAnyRole($user, $manageRoles));
        }

        // Fire Equipment placeholder abilities (hidden from foreman & supervisor)
        foreach (['viewAny', 'view'] as $action) {
            Gate::define("fire.{$action}", fn (User $user): bool => $hasAnyRole($user, $kytAndFireViewRoles));
        }
        foreach (['create', 'update', 'delete'] as $action) {
            Gate::define("fire.{$action}", fn (User $user): bool => $hasAnyRole($user, $manageRoles));
        }

        // Verification placeholder abilities (stage + division_approvers aware)
        $verificationPolicy = new VerificationPolicy;

        Gate::define('verification.viewAny', fn (User $user): bool => $verificationPolicy->canView($user));
        Gate::define('verification.view', fn (User $user): bool => $verificationPolicy->canView($user));

        foreach (['spv', 'she', 'manager', 'plant_head'] as $stage) {
            Gate::define(
                "verification.edit.{$stage}",
                fn (User $user, ?int $divisionId = null): bool => $verificationPolicy->canEditStage($user, $stage, $divisionId),
            );
        }
    }
}
