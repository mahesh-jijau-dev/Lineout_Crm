<?php

namespace Database\Seeders;

use App\Models\Followup;
use App\Models\Lead;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Carbon\Carbon;

class FollowupSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $leads = Lead::all();

        $types = ['call', 'whatsapp', 'meeting', 'site_visit', 'email'];
        $statuses = ['pending', 'completed', 'rescheduled'];

        $count = 0;
        foreach ($leads as $lead) {
            // Create 2-4 followups per lead
            $followupCount = $faker->numberBetween(2, 4);
            
            for ($i = 0; $i < $followupCount; $i++) {
                Followup::create([
                    'lead_id' => $lead->id,
                    'followup_date' => $faker->dateTimeBetween('-30 days', '+30 days'),
                    'followup_time' => $faker->time('H:i'),
                    'type' => $faker->randomElement($types),
                    'notes' => $faker->sentence,
                    'next_followup_date' => $faker->dateTimeBetween('+5 days', '+30 days'),
                    'status' => $faker->randomElement($statuses),
                    'created_at' => $faker->dateTimeBetween('-30 days', 'now'),
                ]);
                $count++;
            }
        }
    }
}
