<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShortUrlFactory extends Factory
{
    public function definition(): array
    {
        $company = Company::factory()->create();

        return [
            'company_id' => $company->id,
            'user_id' => User::factory()->for($company)->create()->id,
            'code' => Str::lower(Str::random(7)),
            'original_url' => fake()->url(),
            'visits' => 0,
        ];
    }
}
