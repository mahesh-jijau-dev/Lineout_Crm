<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketStatusLog;
use Illuminate\Support\Facades\Auth;

class TicketStatusLogService
{
    /**
     * Log a ticket status change
     *
     * @param Ticket $ticket
     * @param string|null $oldStatus
     * @param string $newStatus
     * @param string|null $remarks
     * @param int|null $updatedBy
     * @return TicketStatusLog
     */
    public static function logStatusChange(
        Ticket $ticket,
        ?string $oldStatus,
        string $newStatus,
        ?string $remarks = null,
        ?int $updatedBy = null
    ): TicketStatusLog {
        $updatedBy ??= Auth::id();

        return TicketStatusLog::create([
            'ticket_id' => $ticket->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'remarks' => $remarks,
            'updated_by' => $updatedBy,
        ]);
    }

    /**
     * Get the full status history for a ticket
     *
     * @param Ticket $ticket
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getStatusHistory(Ticket $ticket)
    {
        return $ticket->statusLogs()->with('updatedBy')->latest('created_at')->get();
    }

    /**
     * Get the status change that occurred at a specific time
     *
     * @param Ticket $ticket
     * @param \DateTime $date
     * @return TicketStatusLog|null
     */
    public static function getStatusAtDate(Ticket $ticket, \DateTime $date)
    {
        return TicketStatusLog::where('ticket_id', $ticket->id)
            ->where('created_at', '<=', $date)
            ->latest('created_at')
            ->first();
    }

    /**
     * Get how long the ticket spent in each status
     *
     * @param Ticket $ticket
     * @return array
     */
    public static function getStatusDurations(Ticket $ticket): array
    {
        $logs = $ticket->statusLogs()->orderBy('created_at')->get();
        $durations = [];

        foreach ($logs as $i => $log) {
            $status = $log->new_status;
            $startTime = $log->created_at;
            $endTime = $logs[$i + 1]?->created_at ?? now();

            $duration = $endTime->diffInHours($startTime);

            if (!isset($durations[$status])) {
                $durations[$status] = 0;
            }

            $durations[$status] += $duration;
        }

        return $durations;
    }
}
