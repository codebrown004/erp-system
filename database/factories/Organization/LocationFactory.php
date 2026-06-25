<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Branch;
use App\Models\Organization\Company;
use App\Models\Organization\Location;
use App\Models\Organization\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'branch_id' => Branch::factory(),
            'warehouse_id' => Warehouse::factory(),
            'code' => strtoupper(fake()->unique()->bothify('LOC-###')),
            'name' => fake()->randomElement(['Receiving', 'Cold Storage', 'Rack A', 'Dispatch']),
            'type' => 'storage',
            'status' => 'active',
            'metadata' => ['cycle_count_zone' => fake()->randomElement(['A', 'B', 'C'])],
        ];
    }
}
