<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class SparkTeacherAcademySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Program::query()->firstOrCreate(
            ['slug' => 'spark-teacher-academy'],
            [
                'title' => 'The Spark Teacher Academy',
                'description' => '<p>A 12-week online professional-development programme for teachers, presented by The School House Consult.</p><p>Participants receive updated, advanced teaching tools, a certificate of completion and The Spark Teacher\'s Manual.</p>',
                'featured_image' => 'images/adedamola-ogidan.jpeg',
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
                'dates_confirmed' => false,
                'registrations_open' => false,
                'status' => 'draft',
                'seo_title' => 'The Spark Teacher Academy | Teacher Development Programme',
                'seo_description' => 'Join The Spark Teacher Academy by The School House Consult. A 12-week online professional-development programme for teachers, featuring advanced teaching tools, a completion certificate and The Spark Teacher\'s Manual.',
            ],
        );
    }
}
