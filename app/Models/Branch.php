<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Branch extends Model
{
    protected $fillable = [
        'branch_code',
        'name',
        'address',
        'city',
        'state',    
        'pincode',
        'contact_number',
        'email',
        'status',
    ];

    /**
     * Get the branch admin for this branch.
     * Query: users WHERE branch_id = branches.id AND role = 'branch_admin'
     */
    public function branchAdmin(): HasOne
    {
        return $this->hasOne(User::class, 'branch_id')
            ->where('role', 'branch_admin');
    }

    /**
     * All users in this branch
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Employees in this branch (all users with role='employee')
     */
    public function employees(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'employee');
    }

    /**
     * All leads in this branch
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'branch_id');
    }

    /**
     * All tickets in this branch (through leads)
     */
    public function tickets(): HasManyThrough
    {
        return $this->hasManyThrough(Ticket::class, Lead::class);
    }

    /**
     * All followups in this branch
     */
    public function followups(): HasMany
    {
        return $this->hasMany(Followup::class, 'branch_id');
    }

    /**
     * All confirmations in this branch
     */
    public function confirmations(): HasMany
    {
        return $this->hasMany(Confirmation::class, 'branch_id');
    }

    /**
     * All tasks in this branch
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'branch_id');
    }

    /**
     * All expenses in this branch
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'branch_id');
    }

    /**
     * All survey documents in this branch
     */
    public function surveyDocuments(): HasMany
    {
        return $this->hasMany(SurveyDocument::class, 'branch_id');
    }
}
