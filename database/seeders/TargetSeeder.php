<?php

namespace Database\Seeders;

use App\Models\Target;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Carbon\Carbon;

class TargetSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $employees = User::where('role', 'employee')->get();

        if ($employees->isEmpty()) {
            return;
        }

        $now = Carbon::now();
        $months = [
            ['year' => $now->year, 'month' => $now->month],
            ['year' => $now->subMonth()->year, 'month' => $now->subMonth()->month],
            ['year' => $now->addMonth()->addMonth()->year, 'month' => $now->addMonth()->addMonth()->month],
        ];

        foreach ($employees as $employee) {
            foreach ($months as $monthData) {
                // Check if target already exists
                if (Target::where('employee_id', $employee->id)
                    ->where('year', $monthData['year'])
                    ->where('month', $monthData['month'])
                    ->exists()) {
                    continue;
                }

                Target::create([
                    'employee_id' => $employee->id,
                    'year' => $monthData['year'],
                    'month' => $monthData['month'],
                    'target_amount' => $faker->numberBetween(50000, 500000),
                    'incentive_percentage' => $faker->randomElement([2, 3, 5, 10]),
                ]);
            }
        }
    }
}
