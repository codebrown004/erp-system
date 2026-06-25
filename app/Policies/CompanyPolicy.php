<?php

namespace App\Policies;

use App\Models\Organization\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, 'organization.view');
    }

    public function view(User $user, Company $company): bool
    {
        return $this->hasPermission($user, 'organization.view');
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, 'organization.create');
    }

    public function update(User $user, Company $company): bool
    {
        return $this->hasPermission($user, 'organization.update');
    }

    public function delete(User $user, Company $company): bool
    {
        return $this->hasPermission($user, 'organization.delete');
    }

    private function hasPermission(User $user, string $permission): bool
    {
        return $user->getAllPermissions()->contains('name', $permission);
    }
}
