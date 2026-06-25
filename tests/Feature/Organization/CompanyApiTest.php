<?php

namespace Tests\Feature\Organization;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class CompanyApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_index_requires_authentication(): void
    {
        $this->getJson('/api/v1/companies')
            ->assertUnauthorized();
    }

    public function test_authorized_user_can_create_a_company(): void
    {
        $user = User::factory()->create();
        $this->grantOrganizationPermissions($user);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/companies', [
            'code' => 'ORBIT',
            'name' => 'Orbit Distribution',
            'legal_name' => 'Orbit Distribution Inc.',
            'base_currency' => 'PHP',
            'timezone' => 'Asia/Manila',
            'locale' => 'en',
            'status' => 'active',
            'city' => 'Taguig',
            'country' => 'Philippines',
        ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'ORBIT')
            ->assertJsonPath('data.branches_count', 1)
            ->assertJsonPath('data.departments_count', 3)
            ->assertJsonPath('data.warehouses_count', 1);

        $this->assertDatabaseHas('companies', [
            'code' => 'ORBIT',
            'name' => 'Orbit Distribution',
        ]);
    }

    public function test_user_without_permission_cannot_create_company(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/companies', [
            'code' => 'DENY',
            'name' => 'Denied Company',
            'base_currency' => 'PHP',
            'timezone' => 'Asia/Manila',
            'locale' => 'en',
            'status' => 'active',
        ])->assertForbidden();

        $this->assertDatabaseMissing('companies', ['code' => 'DENY']);
    }

    private function grantOrganizationPermissions(User $user): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['organization.view', 'organization.create', 'organization.update'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $user->givePermissionTo(['organization.view', 'organization.create', 'organization.update']);
    }
}
