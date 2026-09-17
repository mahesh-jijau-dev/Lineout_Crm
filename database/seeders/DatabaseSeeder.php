<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed in order of dependencies
        $this->call([
            BranchSeeder::class,          // 1. Create branches first
            UserSeeder::class,            // 2. Create users (Super Admin, Branch Admin, Employee)
            LeadSeeder::class,            // 3. Create leads linked to branches
            FollowupSeeder::class,        // 4. Create followups linked to leads
            TicketSeeder::class,          // 5. Create tickets linked to leads
            TaskSeeder::class,            // 6. Create tasks linked to employees
            ExpenseSeeder::class,         // 7. Create expenses linked to branches and employees
            TargetSeeder::class,          // 8. Create targets linked to employees
            ConfirmationSeeder::class,    // 9. Create confirmations linked to leads and employees
            AccountSeeder::class,         // 10. Create accounts and collections linked to leads
        ]);
    }
}
