<?php

namespace App\Policies;

use App\Models\Publication;
use App\Models\User;

class PublicationPolicy
{
    /**
     * Determine whether the publication can be viewed.
     */
    public function view(?User $user, Publication $publication): bool
    {
        if ($publication->isPublished()) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->isAdmin() || $user->id === $publication->user_id;
    }

    /**
     * Determine whether the user can create publications.
     */
    public function create(User $user): bool
    {
        return $user->canPublish();
    }

    /**
     * Determine whether the user can update the publication.
     */
    public function update(User $user, Publication $publication): bool
    {
        return $user->isAdmin() || $user->id === $publication->user_id;
    }

    /**
     * Determine whether the user can delete the publication.
     */
    public function delete(User $user, Publication $publication): bool
    {
        return $user->isAdmin() || $user->id === $publication->user_id;
    }

    /**
     * Determine whether the publication file can be downloaded.
     */
    public function download(?User $user, Publication $publication): bool
    {
        return $this->view($user, $publication);
    }
}
