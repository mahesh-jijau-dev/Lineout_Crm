<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $branches = Branch::all();
        $employees = User::where('role', 'employee')->get();

        if ($branches->isEmpty()) {
            return;
        }

        $types = ['travel', 'fuel', 'food', 'equipment', 'office', 'miscellaneous'];

        for ($i = 0; $i < 50; $i++) {
            Expense::create([
                'type' => $faker->randomElement($types),
                'amount' => $faker->numberBetween(100, 10000),
                'branch_id' => $branches->random()->id,
                'employee_id' => $employees->isNotEmpty() ? $employees->random()->id : null,
                'created_by' => 1,
                'date' => $faker->dateTimeBetween('-60 days', 'now'),
                'notes' => $faker->sentence,
                'created_at' => $faker->dateTimeBetween('-60 days', 'now'),
            ]);
        }
    }
}
