<?php

namespace App\Models\legacy;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'employee_code',
        'name',
        'mobile',
        'email',
        'branch_id',
        'designation',
        'joining_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'email', 'email');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(\App\Models\Lead::class, 'assigned_employee_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(\App\Models\Ticket::class, 'assigned_employee_id');
    }

    public function completedTickets(): HasMany
    {
        return $this->hasMany(\App\Models\Ticket::class, 'assigned_employee_id')->where('status', 'completed');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(\App\Models\Task::class, 'assigned_employee_id');
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(\App\Models\Confirmation::class, 'assigned_employee_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(\App\Models\Expense::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(\App\Models\Target::class);
    }

    public function incentives(): HasMany
    {
        return $this->hasMany(\App\Models\Incentive::class);
    }
}
