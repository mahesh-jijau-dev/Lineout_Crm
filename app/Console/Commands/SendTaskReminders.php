<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;

class SendTaskReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders for due tasks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending task reminders...');

        // Get tasks due today
        $todayTasks = Task::whereDate('due_date', Date::today())
            ->where('status', '!=', 'completed')
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($todayTasks as $task) {
            $this->info("Processing today's task: {$task->title}");
            
            // Notify assigned employee (use users table)
            if ($task->assigned_employee_id) {
                $user = User::find($task->assigned_employee_id);
                if ($user && $user->role === 'employee') {
                    NotificationService::notify(
                        $user,
                        'task_due',
                        'Task Due Today',
                        "Task '{$task->title}' is due today!",
                        'Task',
                        $task->id,
                        route('tasks.show', $task)
                    );
                }
            }

            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                NotificationService::notify(
                    $admin,
                    'task_due',
                    'Task Due Today',
                    "Task '{$task->title}' is due today!",
                    'Task',
                    $task->id,
                    route('tasks.show', $task)
                );
            }
        }

        // Get overdue tasks
        $overdueTasks = Task::whereDate('due_date', '<', Date::today())
            ->where('status', '!=', 'completed')
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($overdueTasks as $task) {
            $this->info("Processing overdue task: {$task->title}");
            
            // Notify assigned employee (use users table)
            if ($task->assigned_employee_id) {
                $user = User::find($task->assigned_employee_id);
                if ($user && $user->role === 'employee') {
                    NotificationService::notify(
                        $user,
                        'task_reminder',
                        'Overdue Task Alert',
                        "Task '{$task->title}' is overdue!",
                        'Task',
                        $task->id,
                        route('tasks.show', $task)
                    );
                }
            }

            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                NotificationService::notify(
                    $admin,
                    'task_reminder',
                    'Overdue Task Alert',
                    "Task '{$task->title}' is overdue!",
                    'Task',
                    $task->id,
                    route('tasks.show', $task)
                );
            }
        }

        $this->info('Task reminders sent successfully!');
    }
}
