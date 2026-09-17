<?php

namespace App\Console\Commands;

use App\Models\Followup;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;

class SendFollowupReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'followups:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send follow-up reminders for today and missed follow-ups';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending follow-up reminders...');

        // Get today's follow-ups
        $todayFollowups = Followup::whereDate('followup_date', Date::today())
            ->where('status', 'pending')
            ->get();

        foreach ($todayFollowups as $followup) {
            $this->info("Processing today's follow-up for lead: {$followup->lead->name}");
            
            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                NotificationService::notify(
                    $admin,
                    'followup_today',
                    "Today's Follow-up",
                    "Today's follow-up scheduled for Lead: {$followup->lead->name}",
                    'Lead',
                    $followup->lead_id
                );
            }

            // Notify branch admin
            if ($followup->lead->branch_id) {
                NotificationService::notifyBranch(
                    $followup->lead->branch_id,
                    'followup_today',
                    "Today's Follow-up",
                    "Today's follow-up scheduled for Lead: {$followup->lead->name}",
                    'Lead',
                    $followup->lead_id
                );
            }
        }

        // Get missed follow-ups
        $missedFollowups = Followup::whereDate('followup_date', '<', Date::today())
            ->where('status', 'pending')
            ->get();

        foreach ($missedFollowups as $followup) {
            $this->info("Processing missed follow-up for lead: {$followup->lead->name}");
            
            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                NotificationService::notify(
                    $admin,
                    'followup_missed',
                    "Missed Follow-up",
                    "Follow-up missed for Lead: {$followup->lead->name}",
                    'Lead',
                    $followup->lead_id
                );
            }

            // Notify branch admin
            if ($followup->lead->branch_id) {
                NotificationService::notifyBranch(
                    $followup->lead->branch_id,
                    'followup_missed',
                    "Missed Follow-up",
                    "Follow-up missed for Lead: {$followup->lead->name}",
                    'Lead',
                    $followup->lead_id
                );
            }
        }

        $this->info('Follow-up reminders sent successfully!');
    }
}
