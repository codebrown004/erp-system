<?php

namespace Database\Factories\Organization;

use App\Models\Organization\BusinessUnit;
use App\Models\Organization\Company;
use App\Models\Organization\Division;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessUnit>
 */
class BusinessUnitFactory extends Factory
{
    protected $model = BusinessUnit::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'division_id' => Division::factory(),
            'code' => strtoupper(fake()->unique()->bothify('BU-###')),
            'name' => fake()->catchPhrase(),
            'status' => 'active',
        ];
    }
}
