<?php

namespace App\Services\Organization;

use App\Data\Organization\CompanyData;
use App\Models\Organization\Branch;
use App\Models\Organization\Company;
use App\Models\Organization\CostCenter;
use App\Models\Organization\Department;
use App\Models\Organization\Location;
use App\Models\Organization\Warehouse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrganizationOnboardingService
{
    public function onboardCompany(CompanyData $data, ?User $actor = null): Company
    {
        return DB::transaction(function () use ($data, $actor): Company {
            $company = Company::query()->create([
                'code' => $data->code,
                'name' => $data->name,
                'legal_name' => $data->legalName,
                'registration_number' => $data->registrationNumber,
                'tax_number' => $data->taxNumber,
                'base_currency' => $data->baseCurrency,
                'timezone' => $data->timezone,
                'locale' => $data->locale,
                'status' => $data->status,
                'address_line_1' => $data->addressLine1,
                'address_line_2' => $data->addressLine2,
                'city' => $data->city,
                'state' => $data->state,
                'postal_code' => $data->postalCode,
                'country' => $data->country,
                'settings' => [
                    'fiscal_year_start' => '01-01',
                    'approval_mode' => 'matrix',
                    'multi_branch' => true,
                    'multi_currency' => true,
                ],
            ]);

            $branch = Branch::query()->create([
                'company_id' => $company->id,
                'code' => 'HQ',
                'name' => 'Head Office',
                'type' => 'head_office',
                'timezone' => $data->timezone,
                'is_head_office' => true,
                'status' => 'active',
                'address_line_1' => $data->addressLine1,
                'address_line_2' => $data->addressLine2,
                'city' => $data->city,
                'state' => $data->state,
                'postal_code' => $data->postalCode,
                'country' => $data->country,
            ]);

            $costCenter = CostCenter::query()->create([
                'company_id' => $company->id,
                'code' => 'ADMIN',
                'name' => 'Administration',
                'status' => 'active',
            ]);

            foreach (['Finance', 'Human Resources', 'Operations'] as $departmentName) {
                Department::query()->create([
                    'company_id' => $company->id,
                    'branch_id' => $branch->id,
                    'cost_center_id' => $costCenter->id,
                    'code' => strtoupper(str_replace(' ', '-', $departmentName)),
                    'name' => $departmentName,
                    'status' => 'active',
                ]);
            }

            $warehouse = Warehouse::query()->create([
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'code' => 'MAIN',
                'name' => 'Main Warehouse',
                'type' => 'standard',
                'status' => 'active',
            ]);

            Location::query()->create([
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'warehouse_id' => $warehouse->id,
                'code' => 'RECEIVING',
                'name' => 'Receiving Bay',
                'type' => 'receiving',
                'status' => 'active',
                'metadata' => ['cycle_count_zone' => 'A'],
            ]);

            activity('organization')
                ->causedBy($actor)
                ->performedOn($company)
                ->event('onboarded')
                ->withProperties(['code' => $company->code, 'branch' => 'HQ'])
                ->log('Company onboarded');

            return $company->load(['branches', 'departments', 'warehouses.locations']);
        });
    }
}
