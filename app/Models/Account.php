<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Account extends Model
{
    protected $fillable = [
        'lead_id',
        'survey_amount',
        'advance_amount',
        'paid_amount',
        'remaining_amount',
        'payment_status',
    ];

    protected $casts = [
        'survey_amount' => 'decimal:2',
        'advance_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Calculated: Total paid amount from all collections
     * This should be calculated dynamically instead of storing
     */
    public function getPaidAmountAttribute()
    {
        $collectionSum = $this->collections()->sum('amount') ?? 0;

        if ($collectionSum > 0) {
            return $collectionSum;
        }

        // If paid_amount is explicitly set and there are no collections, use it for backward compatibility.
        if (isset($this->attributes['paid_amount']) && $this->attributes['paid_amount'] !== null) {
            return $this->attributes['paid_amount'];
        }

        return 0;
    }

    /**
     * Calculated: Remaining amount to be paid
     * remaining_amount = survey_amount - paid_amount
     */
    public function getRemainingAmountAttribute()
    {
        // If there are explicit collection records, base remaining amount on them.
        $paidAmount = $this->getPaidAmountAttribute();

        // If remaining_amount is explicitly set and there are no collections, use it for backward compatibility.
        if ($paidAmount === 0 && isset($this->attributes['remaining_amount']) && $this->attributes['remaining_amount'] !== null) {
            return $this->attributes['remaining_amount'];
        }

        return max(0, $this->survey_amount - $paidAmount);
    }
}
