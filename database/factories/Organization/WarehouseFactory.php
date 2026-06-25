<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Branch;
use App\Models\Organization\Company;
use App\Models\Organization\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Warehouse>
 */
class WarehouseFactory extends Factory
{
    protected $model = Warehouse::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'branch_id' => Branch::factory(),
            'code' => strtoupper(fake()->unique()->bothify('WH-###')),
            'name' => fake()->city().' Warehouse',
            'type' => 'standard',
            'status' => 'active',
        ];
    }
}
