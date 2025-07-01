<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Gate;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Delete the given user.
     */
    public function delete(User $user): void
    {
        Gate::authorize('is-admin');
        $user->deleteProfilePhoto();
        $user->tokens->each->delete();
        $user->delete();
    }
}
