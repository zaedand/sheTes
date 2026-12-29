<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', User::class);

        $users = $this->userService->paginate($request->only([
            'search',
            'role_id',
            'division_id',
            'is_active',
            'with_trashed',
            'per_page',
        ]));

        return UserResource::collection($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return response()->json([
            'message' => 'Pengguna berhasil ditambahkan.',
            'data' => new UserResource($user),
        ], 201);
    }

    public function show(User $user): JsonResponse
    {
        Gate::authorize('view', $user);

        return response()->json([
            'data' => new UserResource($user->loadMissing(['role', 'division'])),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $updated = $this->userService->update($user, $request->validated());

        return response()->json([
            'message' => 'Pengguna berhasil diperbarui.',
            'data' => new UserResource($updated),
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        Gate::authorize('delete', $user);

        $this->userService->delete($user);

        return response()->json([
            'message' => 'Pengguna berhasil dihapus.',
        ]);
    }

    public function restore(int $userId): JsonResponse
    {
        $user = User::withTrashed()->findOrFail($userId);

        Gate::authorize('restore', $user);

        $restored = $this->userService->restore($user);

        return response()->json([
            'message' => 'Pengguna berhasil dipulihkan.',
            'data' => new UserResource($restored),
        ]);
    }
}
