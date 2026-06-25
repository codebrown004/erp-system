<?php

namespace Tests\Feature\Organization;

use App\Data\Organization\CompanyData;
use App\Models\Organization\Company;
use App\Models\User;
use App\Services\Organization\OrganizationOnboardingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class OrganizationOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_onboards_a_company_with_operating_structure(): void
    {
        $actor = User::factory()->create();

        $company = app(OrganizationOnboardingService::class)->onboardCompany(
            CompanyData::fromArray([
                'code' => 'NOVA',
                'name' => 'Nova Manufacturing',
                'base_currency' => 'PHP',
                'timezone' => 'Asia/Manila',
                'locale' => 'en',
                'status' => 'active',
            ]),
            $actor,
        );

        $this->assertInstanceOf(Company::class, $company);
        $this->assertSame('NOVA', $company->code);
        $this->assertDatabaseHas('branches', [
            'company_id' => $company->id,
            'code' => 'HQ',
            'is_head_office' => true,
        ]);
        $this->assertDatabaseCount('departments', 3);
        $this->assertDatabaseHas('warehouses', [
            'company_id' => $company->id,
            'code' => 'MAIN',
        ]);
        $this->assertDatabaseHas('locations', [
            'company_id' => $company->id,
            'code' => 'RECEIVING',
        ]);
        $this->assertTrue(Activity::query()->where('event', 'onboarded')->exists());
    }
}
