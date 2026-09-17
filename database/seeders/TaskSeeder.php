<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $employees = User::where('role', 'employee')->get();

        if ($employees->isEmpty()) {
            return;
        }

        $priorities = ['low', 'medium', 'high'];
        $statuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        for ($i = 0; $i < 30; $i++) {
            Task::create([
                'title' => $faker->sentence(5),
                'description' => $faker->paragraph,
                'assigned_employee_id' => $employees->random()->id,
                'created_by' => 1,
                'priority' => $faker->randomElement($priorities),
                'start_date' => $faker->dateTimeBetween('now', '+7 days'),
                'due_date' => $faker->dateTimeBetween('+7 days', '+30 days'),
                'status' => $faker->randomElement($statuses),
                'created_at' => $faker->dateTimeBetween('-30 days', 'now'),
            ]);
        }
    }
}
