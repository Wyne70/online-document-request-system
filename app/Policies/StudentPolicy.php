<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    /**
     * Students may only view their own profile record.
     */
    public function view(User $user, Student $student): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->student && $user->student->id === $student->id;
    }

    /**
     * Only administrators can update student records.
     */
    public function update(User $user, Student $student): bool
    {
        return $user->isAdmin();
    }
}
