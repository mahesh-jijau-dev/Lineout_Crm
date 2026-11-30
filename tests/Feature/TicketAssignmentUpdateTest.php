<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Lead;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAssignmentUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_admin_can_reassign_a_ticket_to_another_employee_in_the_same_branch(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-001',
            'name' => 'Main Branch',
            'address' => 'Branch address',
            'city' => 'City',
            'state' => 'State',
            'pincode' => '123456',
            'contact_number' => '9999999999',
            'email' => 'branch@example.com',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Branch Admin',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'branch_admin',
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);

        $currentEmployee = $this->createEmployee($branch, 'current@example.com', 'EMP-001');
        $newEmployee = $this->createEmployee($branch, 'new@example.com', 'EMP-002');

        $lead = Lead::create([
            'lead_number' => 'LD-' . now()->timestamp,
            'name' => 'Test Lead',
            'mobile_number' => '9999999999',
            'address' => 'Test address',
            'referral_source' => 'other',
            'priority' => 'medium',
            'branch_id' => $branch->id,
            'created_by' => $admin->id,
            'status' => 'finalized',
        ]);

        $ticket = Ticket::create([
            'ticket_number' => 'TKT-' . now()->timestamp,
            'lead_id' => $lead->id,
            'assigned_employee_id' => $currentEmployee->id,
            'survey_location' => 'Site location',
            'survey_date' => now()->toDateString(),
            'status' => 'assigned',
        ]);

        $response = $this->actingAs($admin)->put(route('tickets.update', $ticket), [
            'assigned_employee_id' => $newEmployee->id,
            'survey_location' => $ticket->survey_location,
            'survey_date' => $ticket->survey_date->toDateString(),
            'remarks' => $ticket->remarks,
            'progress_percentage' => $ticket->progress_percentage,
            'status' => $ticket->status,
        ]);

        $response->assertRedirect(route('tickets.show', $ticket));
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'assigned_employee_id' => $newEmployee->id,
        ]);
        $this->assertDatabaseHas('crm_notifications', [
            'user_id' => $newEmployee->id,
            'type' => 'ticket_assigned',
            'related_id' => $ticket->id,
        ]);
    }

    private function createEmployee(Branch $branch, string $email, string $employeeCode): User
    {
        return User::create([
            'name' => 'Test Employee',
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'status' => 'active',
            'employee_code' => $employeeCode,
            'mobile' => '9876543210',
        ]);
    }
}
