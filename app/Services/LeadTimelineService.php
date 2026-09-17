<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadTimeline;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LeadTimelineService
{
    /**
     * Add a timeline entry for a lead
     *
     * @param Lead $lead
     * @param string $action The type of action (created, updated, finalized, etc.)
     * @param string|null $description Detailed description of what happened
     * @param int|null $userId User who performed the action (defaults to current user)
     * @return LeadTimeline
     */
    public static function addEntry(
        Lead $lead,
        string $action,
        ?string $description = null,
        User|int|null $user = null
    ): LeadTimeline {
        $userId = $user instanceof User ? $user->id : $user;
        $userId ??= Auth::id();

        return LeadTimeline::create([
            'lead_id' => $lead->id,
            'action' => $action,
            'description' => $description,
            'user_id' => $userId,
        ]);
    }

    /**
     * Log that a lead was created
     */
    public static function logCreated(Lead $lead, User|int|null $userId = null): LeadTimeline
    {
        return self::addEntry(
            $lead,
            'created',
            'Lead created',
            $userId
        );
    }

    /**
     * Log that a lead was updated
     */
    public static function logUpdated(Lead $lead, array $changes = [], User|int|null $userId = null): LeadTimeline
    {
        $description = 'Lead updated';
        if (!empty($changes)) {
            $description .= ': ' . implode(', ', array_keys($changes));
        }

        return self::addEntry(
            $lead,
            'updated',
            $description,
            $userId
        );
    }

    /**
     * Log that a followup was added
     */
    public static function logFollowupAdded(
        Lead $lead,
        string $description,
        User|int|null $userId = null
    ): LeadTimeline {
        return self::addEntry(
            $lead,
            'followup_added',
            $description,
            $userId
        );
    }

    /**
     * Log that a followup was completed
     */
    public static function logFollowupCompleted(Lead $lead, User|int|null $userId = null): LeadTimeline
    {
        return self::addEntry(
            $lead,
            'followup_completed',
            'Followup completed',
            $userId
        );
    }

    /**
     * Log that a lead was finalized
     */
    public static function logFinalized(Lead $lead, User|int|null $userId = null): LeadTimeline
    {
        return self::addEntry(
            $lead,
            'finalized',
            'Lead finalized',
            $userId
        );
    }

    /**
     * Log that a confirmation was added
     */
    public static function logConfirmationAdded(Lead $lead, User|int|null $userId = null): LeadTimeline
    {
        return self::addEntry(
            $lead,
            'confirmation_added',
            'Confirmation added',
            $userId
        );
    }

    /**
     * Log that a ticket was created
     */
    public static function logTicketCreated(Lead $lead, string $ticketNumber = '', User|int|null $userId = null): LeadTimeline
    {
        return self::addEntry(
            $lead,
            'ticket_created',
            'Ticket created: ' . $ticketNumber,
            $userId
        );
    }

    /**
     * Log that a ticket was updated
     */
    public static function logTicketUpdated(Lead $lead, string $ticketNumber = '', User|int|null $userId = null): LeadTimeline
    {
        return self::addEntry(
            $lead,
            'ticket_updated',
            'Ticket updated: ' . $ticketNumber,
            $userId
        );
    }

    /**
     * Log that a ticket status changed
     */
    public static function logTicketStatusChanged(
        Lead $lead,
        string $ticketNumber,
        string $oldStatus,
        string $newStatus,
        User|int|null $userId = null
    ): LeadTimeline {
        return self::addEntry(
            $lead,
            'ticket_status_changed',
            'Ticket ' . $ticketNumber . ' status: ' . $oldStatus . ' → ' . $newStatus,
            $userId
        );
    }

    /**
     * Get the complete timeline for a lead
     */
    public static function getTimeline(Lead $lead)
    {
        return $lead->timelines()->latestFirst()->with('user')->get();
    }

    /**
     * Get timeline filtered by action type
     */
    public static function getTimelineByAction(Lead $lead, string $action)
    {
        return $lead->timelines()->byAction($action)->latestFirst()->with('user')->get();
    }
}
