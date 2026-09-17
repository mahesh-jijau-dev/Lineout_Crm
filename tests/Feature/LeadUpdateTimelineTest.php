<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Lead;
use App\Models\LeadTimeline;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadUpdateTimelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_lead_status_update_creates_timeline_entry(): void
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
        $user = User::factory()->create([
            'role' => 'super_admin',
            'branch_id' => $branch->id,
        ]);
        $lead = Lead::create([
            'lead_number' => 'LD-' . now()->timestamp,
            'name' => 'Test Lead',
            'mobile_number' => '9999999999',
            'address' => 'Test address',
            'referral_source' => 'other',
            'priority' => 'medium',
            'branch_id' => $branch->id,
            'created_by' => $user->id,
            'status' => 'new',
        ]);

        $response = $this->actingAs($user)->put(route('leads.update', $lead), [
            'name' => 'Updated Lead',
            'mobile_number' => '9876543210',
            'alternate_number' => null,
            'email' => 'updated@example.com',
            'address' => 'Updated address',
            'referral_source' => 'other',
            'priority' => 'high',
            'notes' => 'Updated note',
            'assigned_employee_id' => null,
            'status' => 'closed',
            'branch_id' => $branch->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('lead_timelines', [
            'lead_id' => $lead->fresh()->id,
            'action' => 'updated',
        ]);
        $this->assertTrue(LeadTimeline::where('lead_id', $lead->id)->exists());
    }
}
