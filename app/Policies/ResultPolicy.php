<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Result;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ResultPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return null;
    }

    public function view(User $user, Result $result): bool
    {
        return $this->canEnter($user, $result);
    }

    // Teachers can change scores only until the admin publishes them.
    public function update(User $user, Result $result): bool
    {
        return ! $result->is_published && $this->canEnter($user, $result);
    }

    private function canEnter(User $user, Result $result): bool
    {
        $result->loadMissing('student.schoolClass', 'subject');

        return Gate::forUser($user)->allows('enterResults', [
            $result->student->schoolClass,
            $result->subject,
        ]);
    }
}