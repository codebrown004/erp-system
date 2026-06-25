<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Branch;
use App\Models\Organization\Company;
use App\Models\Organization\CostCenter;
use App\Models\Organization\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'branch_id' => Branch::factory(),
            'cost_center_id' => CostCenter::factory(),
            'code' => strtoupper(fake()->unique()->bothify('DEPT-###')),
            'name' => fake()->randomElement(['Finance', 'People Operations', 'Sales', 'Procurement', 'Inventory']),
            'status' => 'active',
        ];
    }
}
