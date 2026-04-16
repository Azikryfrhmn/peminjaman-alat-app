<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === User::ROLE_ADMIN ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PETUGAS], true);
    }

    public function view(User $user, Category $category): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PETUGAS], true);
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, Category $category): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
