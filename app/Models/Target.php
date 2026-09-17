<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Target extends Model
{
    protected $fillable = [
        'employee_id',
        'year',
        'month',
        'target_amount',
        'achievement_amount',
        'achievement_percentage',
        'incentive_percentage',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'achievement_amount' => 'decimal:2',
        'incentive_percentage' => 'decimal:2',
        'year' => 'integer',
        'month' => 'integer',
        'achievement_percentage' => 'decimal:2',
    ];

    protected $appends = [
        'incentive_amount',
    ];

    public function getIncentiveAmountAttribute()
    {
        return $this->incentives()->latest()->first()?->incentive_amount ?? 0;
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function incentives(): HasMany
    {
        return $this->hasMany(Incentive::class);
    }
}
