<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Invoice;
use Illuminate\Support\Facades\Date;

class Lead extends Model
{
    protected $fillable = [
        'lead_number',
        'name',
        'mobile_number',
        'alternate_number',
        'email',
        'address',
        'referral_source',
        'priority',
        'notes',
        'branch_id',
        'assigned_employee_id',
        'created_by',
        'status',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function followups(): HasMany
    {
        return $this->hasMany(Followup::class);
    }

    public function latestFollowup(): HasOne
    {
        return $this->hasOne(Followup::class)->latestOfMany();
    }

    public function getFollowupStatusAttribute(): string
    {
        /** @var Followup|null $followup */
        $followup = $this->latestFollowup;

        if (!$followup) {
            return 'no_followup';
        }

        if ($followup->status === 'completed') {
            return 'completed';
        }

        if ($followup->status === 'rescheduled') {
            return 'rescheduled';
        }

        $today = Date::today();
        $followupDate = $followup->followup_date->startOfDay();

        if ($followupDate->lt($today)) {
            return 'missed';
        } elseif ($followupDate->eq($today)) {
            return 'today';
        } else {
            return 'pending';
        }
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(Confirmation::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function account(): HasOne
    {
        return $this->hasOne(Account::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function getFinancialSummaryAttribute(): array
    {
        $service = app(\App\Services\FinancialService::class);

        return $service->summarizeLeadFinancials($this->tickets()->get()->map(function ($ticket) {
            return [
                'survey_amount' => (float) ($ticket->survey_amount ?? $ticket->collection_amount ?? 0),
                'paid_amount' => (float) ($ticket->paid_amount ?? $ticket->collection_amount_paid ?? 0),
            ];
        }));
    }

    /**
     * Relationship: Lead timeline (activity history)
     */
    public function timelines(): HasMany
    {
        return $this->hasMany(LeadTimeline::class)->orderByDesc('created_at');
    }

    /**
     * Finalized (green-tick) documents from all OTHER tickets under this lead.
     * Used so a new survey ticket can reference the previous ticket's approved docs.
     */
    public function previousFinalizedDocuments($excludeTicketId = null)
    {
        return SurveyDocument::whereHas('ticket', function ($q) use ($excludeTicketId) {
            $q->where('lead_id', $this->id);
            if ($excludeTicketId) {
                $q->where('id', '!=', $excludeTicketId);
            }
        })->where('is_finalized', true)->latest()->get();
    }

    /**
     * Most recent site location marked under any previous ticket for this lead.
     * Used so the next surveyor can reuse the same GPS location.
     */
    public function lastSiteLocation($excludeTicketId = null)
    {
        return \App\Models\TicketSiteLocation::whereHas('ticket', function ($q) use ($excludeTicketId) {
            $q->where('lead_id', $this->id);
            if ($excludeTicketId) {
                $q->where('id', '!=', $excludeTicketId);
            }
        })->latest('marked_at')->first();
    }
}
