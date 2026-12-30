<?php

namespace App\Http\Controllers;

use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        $filters = $request->only([
            'search',
            'role_id',
            'division_id',
            'is_active',
            'with_trashed',
        ]);

        $users = $this->userService->paginate($filters)->withQueryString();

        return Inertia::render('users/Index', [
            'users' => $users,
            'filters' => [
                'search' => (string) ($filters['search'] ?? ''),
                'role_id' => (string) ($filters['role_id'] ?? ''),
                'division_id' => (string) ($filters['division_id'] ?? ''),
                'is_active' => (string) ($filters['is_active'] ?? ''),
                'with_trashed' => filter_var($filters['with_trashed'] ?? false, FILTER_VALIDATE_BOOL),
            ],
            'roles' => Role::query()->orderBy('id')->get(['id', 'name', 'description']),
            'divisions' => Division::query()->orderBy('sort_order')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pengguna berhasil ditambahkan.',
        ]);

        return back();
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pengguna berhasil diperbarui.',
        ]);

        return back();
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $this->userService->delete($user);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pengguna berhasil dihapus.',
        ]);

        return back();
    }

    public function restore(int $userId): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($userId);

        Gate::authorize('restore', $user);

        $this->userService->restore($user);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pengguna berhasil dipulihkan.',
        ]);

        return back();
    }
}
