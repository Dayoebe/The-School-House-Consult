<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\ProgramRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramRegistration>
 */
class ProgramRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'registration_reference' => 'STA-'.fake()->unique()->numerify('########'),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+234'.fake()->numerify('##########'),
            'whatsapp_number' => '+234'.fake()->numerify('##########'),
            'professional_role' => 'Teacher',
            'institution' => fake()->company(),
            'state' => 'Ondo',
            'teaching_experience' => '3–5 years',
            'motivation' => fake()->paragraph(),
            'additional_information' => null,
            'consent_at' => now(),
            'payment_declared_at' => null,
            'status' => 'new',
        ];
    }
}
