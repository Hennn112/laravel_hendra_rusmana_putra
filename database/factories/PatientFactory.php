<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_name' => $this->faker->name(),
            'patient_address' => $this->faker->address(),
            'patient_phone_number' => $this->faker->phoneNumber(),
            'hospital_id' => $this->faker->numberBetween(1, 3),
        ];
    }
}
