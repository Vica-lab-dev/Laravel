<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Auth\Access\Response;

class WorkingHourPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, WorkingHour $workingHour): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->provider()->exists();
    }

    public function update(User $user, WorkingHour $workingHour): bool
    {
        return $user->provider?->id === $workingHour->provider_id;
    }

    public function delete(User $user, WorkingHour $workingHour): bool
    {
        return $user->provider?->id === $workingHour->provider_id;
    }
}
