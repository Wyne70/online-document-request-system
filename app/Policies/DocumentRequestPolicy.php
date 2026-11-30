<?php

namespace App\Policies;

use App\Models\DocumentRequest;
use App\Models\User;

class DocumentRequestPolicy
{
    /**
     * Students may only view their own requests; admins may view all.
     */
    public function view(User $user, DocumentRequest $request): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->student && $request->student_id === $user->student->id;
    }

    /**
     * Only administrators can update request status.
     */
    public function update(User $user, DocumentRequest $request): bool
    {
        return $user->isAdmin();
    }
}
