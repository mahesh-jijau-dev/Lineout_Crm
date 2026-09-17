<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Followup extends Model
{
    protected $fillable = [
        'lead_id',
        'branch_id',
        'followup_date',
        'followup_time',
        'type',
        'notes',
        'remarks',
        'next_followup_date',
        'status',
        'created_by',
        'assigned_employee_id',
    ];

    protected $casts = [
        'followup_date' => 'datetime',
        'next_followup_date' => 'datetime',
    ];

    // Handle both 'remarks' and 'notes' as the same field
    public function setRemarksAttribute(mixed $value)
    {
        $this->attributes['notes'] = $value;
    }

    public function getRemarksAttribute()
    {
        return $this->attributes['notes'] ?? null;
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * User who performed the followup
     */
    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }

    /**
     * User who created/recorded the followup
     */
    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

