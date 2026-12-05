<?php

namespace App\Policies;

use App\Models\DisciplineLog;
use App\Models\User;

class DisciplineLogPolicy
{
    public function delete(User $user, DisciplineLog $disciplineLog): bool
    {
        return $user->id === $disciplineLog->user_id;
    }
}
