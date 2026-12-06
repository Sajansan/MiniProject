<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function update(User $user, Property $property): bool
    {
        return $user->is($property->user);
    }

    public function delete(User $user, Property $property): bool
    {
        return $this->update($user, $property);
    }
}
