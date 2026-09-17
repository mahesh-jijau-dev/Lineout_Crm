<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $branches = Branch::all();
        $employees = User::where('role', 'employee')->get();

        $statuses = ['new', 'contacted', 'followup', 'interested', 'finalized', 'converted', 'closed', 'cancelled'];
        $priorities = ['low', 'medium', 'high'];
        $sources = ['reference', 'website', 'google_ads', 'facebook', 'instagram', 'walk_in', 'other'];

        for ($i = 1; $i <= 25; $i++) {
            Lead::create([
                'lead_number' => 'LEAD' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'name' => $faker->name,
                'mobile_number' => $faker->phoneNumber,
                'alternate_number' => $faker->phoneNumber,
                'email' => $faker->email,
                'address' => $faker->address,
                'referral_source' => $faker->randomElement($sources),
                'priority' => $faker->randomElement($priorities),
                'notes' => $faker->sentence,
                'branch_id' => $branches->random()->id,
                'assigned_employee_id' => $employees->isNotEmpty() ? $employees->random()->id : null,
                'status' => $faker->randomElement($statuses),
                'created_by' => 1,
                'created_at' => $faker->dateTimeBetween('-3 months', 'now'),
            ]);
        }
    }
}
