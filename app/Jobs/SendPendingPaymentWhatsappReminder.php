<?php

namespace App\Jobs;

use App\Models\Account;
use App\Models\Lead;
use App\Models\Ticket;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPendingPaymentWhatsappReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $leadId;
    protected int $ticketId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $leadId, int $ticketId)
    {
        $this->leadId = $leadId;
        $this->ticketId = $ticketId;
    }

    /**
     * Execute the job.
     *
     * Re-fetch the latest ticket and account data to check current payment status.
     * Only send the payment reminder if there is still a pending amount.
     */
    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);
        $lead = Lead::find($this->leadId);

        if (!$ticket || !$lead) {
            logger()->warning('[WHATSAPP_JOB] Ticket or Lead not found', [
                'lead_id' => $this->leadId,
                'ticket_id' => $this->ticketId,
            ]);

            return;
        }

        $ticketFinancials = [
            'paid_amount' => (float) ($ticket->paid_amount ?? 0),
            'remaining_amount' => (float) ($ticket->remaining_amount ?? 0),
        ];

        $pendingAmount = $ticketFinancials['remaining_amount'];

        if ($pendingAmount <= 0) {
            logger()->info('[WHATSAPP_JOB] No pending amount, skipping payment reminder', [
                'lead_id' => $this->leadId,
                'ticket_id' => $this->ticketId,
                'remaining_amount' => $pendingAmount,
            ]);

            return;
        }

        logger()->info('[WHATSAPP_JOB] Sending pending payment reminder', [
            'lead_id' => $this->leadId,
            'ticket_id' => $this->ticketId,
            'remaining_amount' => $pendingAmount,
        ]);

        NotificationService::sendPendingPaymentWhatsapp(
            $this->leadId,
            $lead->name,
            $ticket->ticket_number,
            (float) $ticketFinancials['paid_amount'],
            (float) $pendingAmount,
            $ticket->payment_status ?? 'pending',
            $ticket->invoice?->invoice_number
        );
    }
}
