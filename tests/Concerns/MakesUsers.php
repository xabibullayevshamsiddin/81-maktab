<?php

namespace Tests\Concerns;

use App\Models\Role;
use App\Models\User;

trait MakesUsers
{
    protected function userAs(string $role, array $attributes = []): User
    {
        $roleId = Role::query()->firstOrCreate(
            ['name' => $role],
            ['label' => User::ROLES[$role] ?? $role, 'level' => User::ROLE_HIERARCHY[$role] ?? 1, 'is_system' => true]
        )->id;

        return User::factory()->create($attributes + ['role_id' => $roleId]);
    }
}
