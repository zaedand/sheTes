<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class UserService
{
    /**
     * Paginate users with optional filters.
     *
     * @param  array{search?: string|null, role_id?: int|string|null, division_id?: int|string|null, is_active?: bool|int|string|null, with_trashed?: bool|int|string|null, per_page?: int|string|null}  $filters
     * @return LengthAwarePaginator<int, User>
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = min(max((int) ($filters['per_page'] ?? 15), 1), 100);

        $query = User::query()->with(['role', 'division']);

        if (filter_var($filters['with_trashed'] ?? false, FILTER_VALIDATE_BOOL)) {
            $query->withTrashed();
        }

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['role_id'])) {
            $query->where('role_id', (int) $filters['role_id']);
        }

        if (! empty($filters['division_id'])) {
            $query->where('division_id', (int) $filters['division_id']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $isActive = filter_var($filters['is_active'], FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    /**
     * Create a new user account.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        $payload = Arr::only($data, [
            'username',
            'name',
            'email',
            'password',
            'role_id',
            'division_id',
            'phone',
            'is_active',
        ]);

        $payload['email'] = mb_strtolower((string) $payload['email']);
        $payload['is_active'] = array_key_exists('is_active', $payload) ? (bool) $payload['is_active'] : true;

        $user = User::create($payload);

        return $user->load(['role', 'division']);
    }

    /**
     * Update an existing user account.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): User
    {
        $payload = Arr::only($data, [
            'username',
            'name',
            'email',
            'password',
            'role_id',
            'division_id',
            'phone',
            'is_active',
        ]);

        if (array_key_exists('email', $payload)) {
            $payload['email'] = mb_strtolower((string) $payload['email']);
        }

        // Keep existing password when field is omitted or blank during edit
        if (! array_key_exists('password', $payload) || blank($payload['password'])) {
            unset($payload['password']);
        }

        $user->fill($payload);
        $user->save();

        return $user->refresh()->load(['role', 'division']);
    }

    /**
     * Soft delete a user account.
     */
    public function delete(User $user): void
    {
        $user->tokens()->delete();
        $user->delete();
    }

    /**
     * Restore a soft-deleted user account.
     */
    public function restore(User $user): User
    {
        $user->restore();

        return $user->refresh()->load(['role', 'division']);
    }
}
