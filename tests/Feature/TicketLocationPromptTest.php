<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Lead;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketLocationPromptTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_employee_sees_location_reminder_when_site_location_is_missing(): void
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

        $employee = User::create([
            'name' => 'Test Employee',
            'email' => 'employee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'status' => 'active',
            'employee_code' => 'EMP-001',
            'mobile' => '9876543210',
        ]);

        $lead = Lead::create([
            'lead_number' => 'LD-' . now()->timestamp,
            'name' => 'Test Lead',
            'mobile_number' => '9999999999',
            'address' => 'Test address',
            'referral_source' => 'other',
            'priority' => 'medium',
            'branch_id' => $branch->id,
            'created_by' => $employee->id,
            'status' => 'new',
        ]);

        $ticket = Ticket::create([
            'ticket_number' => 'TKT-' . now()->timestamp,
            'lead_id' => $lead->id,
            'assigned_employee_id' => $employee->id,
            'survey_location' => 'Site location',
            'survey_date' => now()->toDateString(),
            'status' => 'assigned',
        ]);

        $response = $this->actingAs($employee)->get(route('tickets.show', $ticket));

        $response->assertOk();
        $response->assertSee('Please mark the site location before continuing');
        $response->assertSee('Mark Site Location');
    }
}
