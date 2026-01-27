<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => \App\Models\Organization::factory(),
            'vendor_id' => \App\Models\Vendor::factory(),
            'amount' => fake()->randomFloat(2, 100, 50000),
            'status' => fake()->randomElement(InvoiceStatus::cases()),
        ];
    }
}
