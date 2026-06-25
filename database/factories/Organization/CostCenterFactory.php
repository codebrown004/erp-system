<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Company;
use App\Models\Organization\CostCenter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CostCenter>
 */
class CostCenterFactory extends Factory
{
    protected $model = CostCenter::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'code' => strtoupper(fake()->unique()->bothify('CC-###')),
            'name' => fake()->bs(),
            'manager_name' => fake()->name(),
            'status' => 'active',
        ];
    }
}
