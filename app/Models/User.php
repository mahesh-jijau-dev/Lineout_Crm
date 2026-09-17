<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',
        'status',
        'employee_code',
        'mobile',
        'designation',
        'joining_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'joining_date' => 'date',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Relationship for branch admin (only if role='branch_admin')
     */
    public function managedBranch(): HasMany
    {
        return $this->hasMany(Branch::class, 'branch_admin_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'created_by');
    }

    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function createdExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    public function collectedPayments(): HasMany
    {
        return $this->hasMany(Collection::class, 'collected_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(CrmNotification::class);
    }

    /**
     * Leads assigned to this user (only for employees)
     * For branch admin: should use branch()->leads()
     */
    public function assignedLeads(): HasMany
    {
        return $this->hasMany(Lead::class, 'assigned_employee_id');
    }

    /**
     * Tickets assigned to this user (only for employees)
     * For branch admin: filter through branch leads
     */
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_employee_id');
    }

    public function completedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_employee_id')->where('status', 'completed');
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_employee_id');
    }

    public function assignedConfirmations(): HasMany
    {
        return $this->hasMany(Confirmation::class, 'assigned_employee_id');
    }

    public function employeeExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'employee_id');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(Target::class, 'employee_id');
    }

    public function incentives(): HasMany
    {
        return $this->hasMany(Incentive::class, 'employee_id');
    }

    public function generatedInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'generated_by');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBranchAdmin(): bool
    {
        return $this->role === 'branch_admin';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaves(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Leave::class);
    }

    public function approvedLeaves(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Leave::class, 'approved_by');
    }
}
