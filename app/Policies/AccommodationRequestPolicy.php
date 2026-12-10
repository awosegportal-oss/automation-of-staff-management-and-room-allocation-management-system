<?php

namespace App\Policies;

use App\Models\AccommodationRequest;
use App\Models\User;

class AccommodationRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function viewStaff(User $user, AccommodationRequest $request): bool
    {
        return $user->id === $request->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function approve(User $user): bool
    {
        return $user->isAdmin();
    }

    public function updateStatus(User $user): bool
    {
        return $user->isAdmin();
    }
}
