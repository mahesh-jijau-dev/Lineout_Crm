<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Ensure we have a branch
$branch = App\Models\Branch::first() ?? App\Models\Branch::create([
    'name' => 'Test Branch',
    'address' => 'Test address',
    'created_by' => 1,
    'status' => 'active'
]);

// Create lead
$lead = App\Models\Lead::create([
    'lead_number' => 'LD-' . time(),
    'name' => 'Test Lead',
    'mobile_number' => '9999999999',
    'email' => 'test@example.com',
    'address' => 'Test addr',
    'branch_id' => $branch->id,
    'status' => 'finalized',
    'created_by' => 1,
]);

// Find a user to assign
$user = App\Models\User::first();
if (! $user) {
    echo "NO_USER\n";
    exit(0);
}

// Create ticket
$ticket = App\Models\Ticket::create([
    'ticket_number' => 'TKT-' . time(),
    'lead_id' => $lead->id,
    'assigned_employee_id' => $user->id,
    'survey_location' => 'Test location',
    'survey_date' => date('Y-m-d'),
    'remarks' => 'test ticket',
    'collection_amount' => 15000,
    'collection_amount_paid' => 0,
    'status' => 'assigned',
]);

// Prepare closing payload
$validated = [
    'client_name' => 'Client Name',
    'survey_completion_date' => date('Y-m-d'),
    'customer_confirmation' => 'yes',
    'closing_remarks' => 'ok',
    'supervisor_id' => $user->id,
    'assistant_id' => null,
    'payment_mode' => 'cash',
    'cash_amount' => 10000,
    'online_amount' => 0,
    'final_amount' => 10000,
    'ticket_id' => $ticket->id,
    'closed_at' => date('Y-m-d H:i:s'),
    'collected_amount' => 10000,
];

App\Models\TicketClosingForm::create($validated);

$ticket->update(['status' => 'completed']);

$paidBefore = $ticket->collection_amount_paid ?? 0;
$newPaid = $paidBefore + ($validated['final_amount'] ?? 0);
$ticket->collection_amount_paid = $newPaid;
$ticket->save();

$expected = $ticket->collection_amount ?? 0;
$pending = max(0, $expected - $newPaid);
$message = "Dear {$lead->name}, your survey for ticket {$ticket->ticket_number} is completed. Paid: ₹{$newPaid}. Pending: ₹{$pending}.";

App\Services\NotificationService::sendWhatsappToLead($ticket->lead_id, $message);

echo "TICKET:\n";
var_export(DB::select("SELECT id,collection_amount,collection_amount_paid,status FROM tickets WHERE id={$ticket->id}"));

echo "\nCLOSING:\n";
var_export(DB::select("SELECT * FROM ticket_closing_forms WHERE ticket_id={$ticket->id}"));

echo "\nNOTIF:\n";
var_export(DB::select("SELECT * FROM crm_notifications WHERE related_model='Lead' AND related_id={$ticket->lead_id} ORDER BY id DESC LIMIT 1"));

echo "\nDONE\n";
