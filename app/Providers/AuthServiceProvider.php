<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Account;
use App\Models\Branch;
use App\Models\Confirmation;
use App\Models\Expense;
use App\Models\User;
use App\Models\Followup;
use App\Models\Lead;
use App\Models\LeadTimeline;
use App\Models\Target;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\TicketStatusLog;
use App\Models\Invoice;
use App\Models\Leave;
use App\Policies\AccountPolicy;
use App\Policies\BranchPolicy;
use App\Policies\ConfirmationPolicy;
use App\Policies\UserPolicy;
use App\Policies\ExpensePolicy;
use App\Policies\FollowupPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\LeadPolicy;
use App\Policies\LeadTimelinePolicy;
use App\Policies\TargetPolicy;
use App\Policies\TaskPolicy;
use App\Policies\TicketPolicy;
use App\Policies\LeavePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Account::class => AccountPolicy::class,
        Branch::class => BranchPolicy::class,
        Confirmation::class => ConfirmationPolicy::class,
        User::class => UserPolicy::class,
        Expense::class => ExpensePolicy::class,
        Followup::class => FollowupPolicy::class,
        Lead::class => LeadPolicy::class,
        LeadTimeline::class => LeadTimelinePolicy::class,
        Target::class => TargetPolicy::class,
        Task::class => TaskPolicy::class,
        Ticket::class => TicketPolicy::class,
        Invoice::class => InvoicePolicy::class,
        Leave::class => LeavePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
