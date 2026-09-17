<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Collection;
use App\Models\Lead;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');
        $leads = Lead::where('status', 'converted')->get();

        if ($leads->isEmpty()) {
            return;
        }

        foreach ($leads as $lead) {
            // Create account if it doesn't exist
            if (!Account::where('lead_id', $lead->id)->exists()) {
                $surveyAmount = $faker->numberBetween(10000, 100000);
                $advanceAmount = $faker->numberBetween(0, $surveyAmount * 0.5);
                $paidAmount = $faker->numberBetween($advanceAmount, $surveyAmount);

                $account = Account::create([
                    'lead_id' => $lead->id,
                    'survey_amount' => $surveyAmount,
                    'advance_amount' => $advanceAmount,
                    'paid_amount' => $paidAmount,
                    'remaining_amount' => $surveyAmount - $paidAmount,
                ]);

                // Add some collections
                if ($paidAmount > 0) {
                    Collection::create([
                        'account_id' => $account->id,
                        'amount' => $paidAmount,
                        'payment_method' => $faker->randomElement(['cash', 'online', 'bank_transfer', 'cheque']),
                        'transaction_id' => $faker->randomElement(['online', 'bank_transfer']) === 'online' ? $faker->uuid : null,
                        'cheque_number' => $faker->randomElement(['cash', 'bank_transfer']) === 'cheque' ? $faker->bankAccountNumber : null,
                        'payment_date' => $faker->dateTimeBetween('-30 days', 'now'),
                        'collected_by' => 1,
                    ]);
                }
            }
        }
    }
}
