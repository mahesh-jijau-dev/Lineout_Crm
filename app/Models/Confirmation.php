<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Confirmation extends Model
{
    protected $fillable = [
        'lead_id',
        'branch_id',
        'assigned_employee_id',
        'reminder_date',
        'reminder_type',
        'notes',
        'action',
        'postponed_date',
        'status',
    ];

    protected $casts = [
        'reminder_date' => 'datetime',
        'postponed_date' => 'datetime',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }
}
