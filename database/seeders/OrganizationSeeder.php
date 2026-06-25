<?php

namespace Database\Seeders;

use App\Data\Organization\CompanyData;
use App\Models\User;
use App\Services\Organization\OrganizationOnboardingService;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->doesntExist()) {
            return;
        }

        app(OrganizationOnboardingService::class)->onboardCompany(
            CompanyData::fromArray([
                'code' => 'ACME',
                'name' => 'Acme Enterprise Group',
                'legal_name' => 'Acme Enterprise Group Holdings Inc.',
                'registration_number' => 'REG-2026-0001',
                'tax_number' => 'TIN-123-456-789',
                'base_currency' => 'PHP',
                'timezone' => 'Asia/Manila',
                'locale' => 'en',
                'status' => 'active',
                'address_line_1' => '30 Enterprise Avenue',
                'city' => 'Makati',
                'state' => 'Metro Manila',
                'postal_code' => '1226',
                'country' => 'Philippines',
            ]),
            User::query()->first(),
        );
    }
}
