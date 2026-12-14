<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => fake()->sentence(3), 'slug' => fake()->unique()->slug(), 'description' => fake()->paragraph(), 'status' => 'draft'];
    }

    public function sparkTeacherAcademy(): static
    {
        return $this->state(fn (): array => [
            'title' => 'The Spark Teacher Academy',
            'slug' => 'spark-teacher-academy',
            'description' => 'A 12-week online professional-development programme for teachers.',
            'target_audience' => 'Teachers seeking to strengthen their professional practice.',
            'duration' => '12 weeks',
            'cohort' => 'Cohort 1',
            'delivery_mode' => 'Online',
            'starts_on' => '2027-01-09',
            'ends_on' => '2027-03-27',
            'session_schedule' => 'Every Saturday, 12 PM – 2 PM',
            'investment_amount' => 50000,
            'facilitator_name' => 'Adedamola Ogidan',
            'facilitator_title' => 'Principal Consultant & Lead Facilitator',
            'dates_confirmed' => true,
            'registrations_open' => true,
            'status' => 'published',
        ]);
    }
}
