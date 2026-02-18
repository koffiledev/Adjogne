<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Générer un numéro de téléphone Togo (+228)
        $phone = '+228' . fake()->numerify('## ## ## ##');

        return [
            'name' => fake()->name(),
            'phone' => $phone,
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'shop_name' => fake()->company(),
            'business_type' => fake()->randomElement(['retail', 'ecommerce', 'wholesale', 'service', 'restaurant', 'other']),
            'sector' => fake()->randomElement(['fashion', 'electronics', 'food', 'beauty', 'sports', 'home', 'automotive', 'other']),
            'company_size' => fake()->randomElement(['solo', 'small', 'medium', 'large']),
        ];
    }
}
