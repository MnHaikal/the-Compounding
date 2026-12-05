<?php

namespace App\Policies;

use App\Models\SavedBlueprint;
use App\Models\User;

class SavedBlueprintPolicy
{
    public function view(User $user, SavedBlueprint $blueprint): bool
    {
        return $user->id === $blueprint->user_id;
    }

    public function update(User $user, SavedBlueprint $blueprint): bool
    {
        return $user->id === $blueprint->user_id;
    }

    public function delete(User $user, SavedBlueprint $blueprint): bool
    {
        return $user->id === $blueprint->user_id;
    }
}
