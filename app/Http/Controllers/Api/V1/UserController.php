<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends BaseApiController
{
    public function __construct(private readonly UserService $userService) {}

    /** GET /api/v1/users */
    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->paginate(
            filters: $request->only(['search', 'role', 'status', 'sort_by', 'sort_dir']),
            perPage: $request->integer('per_page', 15)
        );

        return $this->paginated(UserResource::collection($users)->resource, 'Utilisateurs');
    }

    /** GET /api/v1/users/{uuid} */
    public function show(User $user): JsonResponse
    {
        return $this->success(new UserResource($user));
    }

    /** PUT /api/v1/users/{uuid} */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $updated = $this->userService->update($user, $request->validated());

        return $this->success(new UserResource($updated), 'Mis à jour avec succès');
    }

    /** DELETE /api/v1/users/{uuid} */
    public function destroy(User $user): JsonResponse
    {
        $this->userService->delete($user);

        return $this->noContent();
    }
}
