<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Company;
use App\Models\Organization\Division;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Division>
 */
class DivisionFactory extends Factory
{
    protected $model = Division::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'code' => strtoupper(fake()->unique()->bothify('DIV-###')),
            'name' => fake()->companySuffix().' Division',
            'status' => 'active',
        ];
    }
}
