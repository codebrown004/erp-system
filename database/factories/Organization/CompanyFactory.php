<?php

namespace Database\Factories\Organization;

use App\Models\Organization\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        $name = fake()->company();

        return [
            'code' => strtoupper(Str::limit(Str::slug($name, ''), 12, '')),
            'name' => $name,
            'legal_name' => $name.' Inc.',
            'registration_number' => fake()->numerify('REG-########'),
            'tax_number' => fake()->numerify('TIN-###-###-###'),
            'base_currency' => 'PHP',
            'timezone' => 'Asia/Manila',
            'locale' => 'en',
            'status' => 'active',
            'address_line_1' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'postal_code' => fake()->postcode(),
            'country' => 'Philippines',
            'settings' => ['fiscal_year_start' => '01-01'],
        ];
    }
}
