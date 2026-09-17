<?php

namespace Database\Seeders;

use App\Models\Confirmation;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ConfirmationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $leads = Lead::where('status', 'finalized')->get();
        $employees = User::where('role', 'employee')->get();

        if ($leads->isEmpty() || $employees->isEmpty()) {
            return;
        }

        $reminderTypes = ['call', 'whatsapp', 'message'];
        $actions = ['call', 'whatsapp', 'confirmed', 'postponed', 'cancelled'];

        foreach ($leads->take(15) as $lead) {
            // Create confirmation if it doesn't exist
            if (!Confirmation::where('lead_id', $lead->id)->exists()) {
                Confirmation::create([
                    'lead_id' => $lead->id,
                    'assigned_employee_id' => $employees->random()->id,
                    'reminder_date' => $faker->dateTimeBetween('now', '+30 days'),
                    'reminder_type' => $faker->randomElement($reminderTypes),
                    'notes' => $faker->sentence,
                    'action' => $faker->randomElement($actions),
                    'created_at' => $faker->dateTimeBetween('-30 days', 'now'),
                ]);
            }
        }
    }
}
