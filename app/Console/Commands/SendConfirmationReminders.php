<?php

namespace App\Console\Commands;

use App\Models\Confirmation;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;

class SendConfirmationReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'confirmations:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders for pending confirmations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending confirmation reminders...');

        // Get confirmations due today
        $todayConfirmations = Confirmation::whereDate('reminder_date', Date::today())
            ->where('status', 'pending')
            ->get();

        foreach ($todayConfirmations as $confirmation) {
            $this->info("Processing today's confirmation for lead: {$confirmation->lead->name}");
            
            // Notify assigned employee (use users table)
            if ($confirmation->assigned_employee_id) {
                $user = User::find($confirmation->assigned_employee_id);
                if ($user && $user->role === 'employee') {
                    NotificationService::notify(
                        $user,
                        'confirmation_pending',
                        'Confirmation Reminder',
                        "Confirmation pending for lead: {$confirmation->lead->name}",
                        'Lead',
                        $confirmation->lead_id,
                        route('leads.show', $confirmation->lead)
                    );
                }
            }

            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                NotificationService::notify(
                    $admin,
                    'confirmation_pending',
                    'Confirmation Reminder',
                    "Confirmation pending for lead: {$confirmation->lead->name}",
                    'Lead',
                    $confirmation->lead_id,
                    route('leads.show', $confirmation->lead)
                );
            }

            // Notify branch admins
            if ($confirmation->lead->branch_id) {
                NotificationService::notifyBranch(
                    $confirmation->lead->branch_id,
                    'confirmation_pending',
                    'Confirmation Reminder',
                    "Confirmation pending for lead: {$confirmation->lead->name}",
                    'Lead',
                    $confirmation->lead_id,
                    route('leads.show', $confirmation->lead)
                );
            }
        }

        // Get overdue confirmations
        $overdueConfirmations = Confirmation::whereDate('reminder_date', '<', Date::today())
            ->where('status', 'pending')
            ->get();

        foreach ($overdueConfirmations as $confirmation) {
            $this->info("Processing overdue confirmation for lead: {$confirmation->lead->name}");
            
            // Notify assigned employee (use users table)
            if ($confirmation->assigned_employee_id) {
                $user = User::find($confirmation->assigned_employee_id);
                if ($user && $user->role === 'employee') {
                    NotificationService::notify(
                        $user,
                        'confirmation_pending',
                        'Overdue Confirmation Alert',
                        "Confirmation overdue for lead: {$confirmation->lead->name}",
                        'Lead',
                        $confirmation->lead_id,
                        route('leads.show', $confirmation->lead)
                    );
                }
            }

            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                NotificationService::notify(
                    $admin,
                    'confirmation_pending',
                    'Overdue Confirmation Alert',
                    "Confirmation overdue for lead: {$confirmation->lead->name}",
                    'Lead',
                    $confirmation->lead_id,
                    route('leads.show', $confirmation->lead)
                );
            }

            // Notify branch admins
            if ($confirmation->lead->branch_id) {
                NotificationService::notifyBranch(
                    $confirmation->lead->branch_id,
                    'confirmation_pending',
                    'Overdue Confirmation Alert',
                    "Confirmation overdue for lead: {$confirmation->lead->name}",
                    'Lead',
                    $confirmation->lead_id,
                    route('leads.show', $confirmation->lead)
                );
            }
        }

        $this->info('Confirmation reminders sent successfully!');
    }
}
