<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $leads = Lead::where('status', 'finalized')->get();
        $employees = User::where('role', 'employee')->get();

        if ($leads->isEmpty() || $employees->isEmpty()) {
            return; // Skip if no finalized leads or employees
        }

        $statuses = ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure', 'completed', 'cancelled'];

        for ($i = 1; $i <= 20; $i++) {
            Ticket::create([
                'ticket_number' => 'TKT' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'lead_id' => $leads->random()->id,
                'assigned_employee_id' => $employees->random()->id,
                'survey_location' => $faker->address,
                'survey_date' => $faker->dateTimeBetween('now', '+30 days'),
                'remarks' => $faker->sentence,
                'progress_percentage' => $faker->numberBetween(0, 100),
                'status' => $faker->randomElement($statuses),
                'created_at' => $faker->dateTimeBetween('-30 days', 'now'),
            ]);
        }
    }
}
