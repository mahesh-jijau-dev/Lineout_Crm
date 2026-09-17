<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incentive extends Model
{
    protected $fillable = [
        'target_id',
        'employee_id',
        'year',
        'month',
        'achievement_amount',
        'achievement_percentage',
        'extra_amount',
        'incentive_percentage',
        'incentive_amount',
        'rank',
    ];

    protected $casts = [
        'achievement_amount' => 'decimal:2',
        'extra_amount' => 'decimal:2',
        'incentive_percentage' => 'decimal:2',
        'incentive_amount' => 'decimal:2',
        'year' => 'integer',
        'month' => 'integer',
        'rank' => 'integer',
        'achievement_percentage' => 'decimal:2',
    ];

    public function target(): BelongsTo
    {
        return $this->belongsTo(Target::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
