<?php

namespace App\Policies;

use App\Models\Borrowing;
use App\Models\User;

class BorrowingPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === User::ROLE_ADMIN ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PETUGAS], true);
    }

    public function view(User $user, Borrowing $borrowing): bool
    {
        return $user->role === User::ROLE_ADMIN
            || $user->role === User::ROLE_PETUGAS
            || $borrowing->user_id === $user->id;
    }

    public function update(User $user, Borrowing $borrowing): bool
    {
        return $user->role === User::ROLE_PETUGAS
            && in_array($borrowing->status, [Borrowing::STATUS_MENUNGGU, Borrowing::STATUS_PENGEMBALIAN], true);
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
