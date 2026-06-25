<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Branch;
use App\Models\Organization\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'code' => strtoupper(fake()->unique()->bothify('BR-###')),
            'name' => fake()->city().' Branch',
            'type' => 'branch',
            'timezone' => 'Asia/Manila',
            'is_head_office' => false,
            'status' => 'active',
            'address_line_1' => fake()->streetAddress(),
            'city' => fake()->city(),
            'country' => 'Philippines',
        ];
    }
}
