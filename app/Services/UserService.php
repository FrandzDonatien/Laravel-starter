<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class UserService
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return User::filter($filters)->latest()->paginate($perPage);
    }

    public function update(User $user, array $data): User
    {
        if (isset($data['avatar'])) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $data['avatar']->store('avatars', 'public');
        }
        $user->update($data);
        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        if ($user->avatar) Storage::disk('public')->delete($user->avatar);
        return $user->delete();
    }
}
