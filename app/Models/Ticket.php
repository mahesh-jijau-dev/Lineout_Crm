<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Invoice;
use App\Models\TicketSiteLocation;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'lead_id',
        'assigned_employee_id',
        'survey_location',
        'survey_date',
        'remarks',
        'collection_amount',
        'collection_amount_paid',
        'survey_amount',
        'paid_amount',
        'remaining_amount',
        'payment_status',
        'progress_percentage',
        'status',
    ];

    protected $casts = [
        'survey_date' => 'date',
        'collection_amount' => 'decimal:2',
        'collection_amount_paid' => 'decimal:2',
        'survey_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }

    /**
     * Relationship: Documents/files exchanged on this ticket.
     * Ordered oldest-first to support the chat-style upload thread.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(SurveyDocument::class)->orderBy('created_at');
    }

    public function closingForm(): HasOne
    {
        return $this->hasOne(TicketClosingForm::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    /**
     * Relationship: Status change logs (audit trail)
     */
    public function statusLogs(): HasMany
    {
        return $this->hasMany(TicketStatusLog::class)->orderByDesc('created_at');
    }

    /**
     * Latest site location marked by any employee on this ticket.
     */
    public function siteLocation(): HasOne
    {
        return $this->hasOne(TicketSiteLocation::class)->latestOfMany('marked_at');
    }

    /**
     * All site location history (if multiple visits)
     */
    public function siteLocations(): HasMany
    {
        return $this->hasMany(TicketSiteLocation::class)->orderByDesc('marked_at');
    }

    public function getSurveyAmountAttribute($value): float
    {
        if ($value !== null && $value !== '') {
            return (float) $value;
        }

        return (float) ($this->attributes['collection_amount'] ?? 0);
    }

    public function getPaidAmountAttribute($value): float
    {
        $collectionSum = (float) $this->collections()->sum('amount');

        if ($collectionSum > 0) {
            return $collectionSum;
        }

        if ($value !== null && $value !== '') {
            return (float) $value;
        }

        return (float) ($this->attributes['collection_amount_paid'] ?? 0);
    }

    public function getRemainingAmountAttribute(): float
    {
        return round(max(0, $this->survey_amount - $this->paid_amount), 2);
    }

    public function getPaymentStatusAttribute($value): string
    {
        if (!empty($value)) {
            return $value;
        }

        return app(\App\Services\FinancialService::class)->resolvePaymentStatus($this->paid_amount, $this->survey_amount);
    }
}
