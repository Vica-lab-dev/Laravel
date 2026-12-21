<?php

namespace App\Policies;

use App\Models\ProviderException;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProviderExceptionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ProviderException $providerException): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->provider()->exists();
    }

    public function update(User $user, ProviderException $providerException): bool
    {
        return $user->provider?->id === $providerException->provider_id;
    }

    public function delete(User $user, ProviderException $providerException): bool
    {
        return $user->provider->id === $providerException->provider_id;
    }
}
