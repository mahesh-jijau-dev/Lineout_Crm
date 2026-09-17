<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\Lead;
use App\Models\Ticket;
use App\Models\WhatsappPendingReminder;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class ProcessPendingWhatsappReminders extends Command
{
    protected $signature = 'whatsapp:send-pending-reminders';

    protected $description = 'Process and send pending WhatsApp payment reminders scheduled for 7 days after ticket closure';

    public function handle(): int
    {
        $reminders = WhatsappPendingReminder::where('status', 'pending')
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($reminders->isEmpty()) {
            $this->info('No pending WhatsApp reminders to process.');

            return self::SUCCESS;
        }

        $this->info("Processing {$reminders->count()} pending WhatsApp reminders...");

        foreach ($reminders as $reminder) {
            try {
                $lead = Lead::find($reminder->lead_id);
                $ticket = Ticket::find($reminder->ticket_id);

                if (!$lead || !$ticket) {
                    $this->warn("Skipping reminder #{$reminder->id}: Lead or Ticket not found");
                    $reminder->update(['status' => 'failed']);

                    continue;
                }

                $pendingAmount = (float) ($ticket->remaining_amount ?? 0);

                if ($pendingAmount <= 0) {
                    $this->info("Reminder #{$reminder->id}: Payment completed, skipping reminder");
                    $reminder->update(['status' => 'sent', 'sent_at' => now()]);

                    continue;
                }

                $paidAmount = (float) ($ticket->paid_amount ?? 0);

                $this->info("Sending pending payment reminder to lead {$lead->id} (ticket {$ticket->ticket_number})");

                NotificationService::sendPendingPaymentWhatsapp(
                    $lead->id,
                    $lead->name,
                    $ticket->ticket_number,
                    (float) $paidAmount,
                    (float) $pendingAmount,
                    $ticket->payment_status ?? 'pending',
                    $ticket->invoice?->invoice_number
                );

                $reminder->update(['status' => 'sent', 'sent_at' => now()]);
                $this->info("✓ Reminder #{$reminder->id} sent successfully");
            } catch (\Throwable $e) {
                $this->error("Error processing reminder #{$reminder->id}: {$e->getMessage()}");
                $reminder->update(['status' => 'failed']);
            }
        }

        $this->info('Pending WhatsApp reminders processing completed.');

        return self::SUCCESS;
    }
}
