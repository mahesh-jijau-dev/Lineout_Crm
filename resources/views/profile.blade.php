@extends('layouts.app')

@section('title', 'Profile')
@section('page-title', 'Your Profile')

@section('content')
<style>
    :root {
        --ink: #0f172a;
        --ink-soft: #64748b;
        --ink-faint: #94a3b8;
        --line: #e2e8f0;
        --line-soft: #eef1f6;
        --surface: #ffffff;
        --surface-muted: #f8fafc;

        --blue: #2563eb;
        --blue-soft: #eff4ff;
        --emerald: #059669;
        --emerald-soft: #ecfdf5;
        --violet: #7c3aed;
        --violet-soft: #f5f0fe;
        --amber: #d97706;
        --rose: #e11d48;
    }

    .pf-stat {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 20px 22px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .pf-stat:hover {
        border-color: #cbd5e1;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 20px -12px rgba(15, 23, 42, .12);
    }

    .pf-stat-num {
        font-size: 1.85rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .pf-stat-label {
        margin-top: 6px;
        font-size: .8rem;
        font-weight: 500;
        color: var(--ink-soft);
    }

    .pf-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .pf-icon-blue {
        background: var(--blue-soft);
        color: var(--blue);
    }

    .pf-icon-emerald {
        background: var(--emerald-soft);
        color: var(--emerald);
    }

    .pf-icon-violet {
        background: var(--violet-soft);
        color: var(--violet);
    }

    .pf-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
    }

    .pf-header {
        padding: 28px 32px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 18px;
        background: var(--surface-muted);
        border-radius: 14px 14px 0 0;
    }

    .pf-avatar {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        background: var(--ink);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        flex-shrink: 0;
        letter-spacing: -0.02em;
    }

    .pf-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--ink);
        letter-spacing: -0.01em;
    }

    .pf-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        font-size: .75rem;
        font-weight: 600;
        color: var(--blue);
        background: var(--blue-soft);
        padding: 4px 10px;
        border-radius: 999px;
    }

    .pf-branch {
        font-size: .8rem;
        color: var(--ink-soft);
        margin-top: 4px;
    }

    .pf-section-title {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--ink-faint);
        margin-bottom: 18px;
    }

    .pf-label {
        display: block;
        font-size: .82rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 7px;
    }

    .pf-input {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--surface);
        color: var(--ink);
        font-size: .9rem;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .pf-input::placeholder {
        color: var(--ink-faint);
    }

    .pf-input:focus {
        outline: none;
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .pf-input:disabled {
        background: var(--surface-muted);
        color: var(--ink-soft);
        border-color: var(--line-soft);
        cursor: not-allowed;
    }

    .pf-error {
        font-size: .78rem;
        color: var(--rose);
        margin-top: 6px;
    }

    .pf-hint {
        font-size: .82rem;
        color: var(--ink-soft);
        margin-top: 2px;
        margin-bottom: 20px;
    }

    .pf-divider {
        border-top: 1px solid var(--line);
    }

    .pf-btn-primary {
        background: var(--ink);
        color: #fff;
        font-weight: 600;
        font-size: .88rem;
        border-radius: 8px;
        padding: 10px 22px;
        border: 1px solid var(--ink);
        transition: background .15s ease, transform .1s ease;
    }

    .pf-btn-primary:hover {
        background: #1e293b;
    }

    .pf-btn-primary:active {
        transform: translateY(1px);
    }

    .pf-btn-secondary {
        background: var(--surface);
        color: var(--ink);
        font-weight: 600;
        font-size: .88rem;
        border-radius: 8px;
        padding: 10px 22px;
        border: 1px solid var(--line);
        transition: background .15s ease, border-color .15s ease;
    }

    .pf-btn-secondary:hover {
        background: var(--surface-muted);
        border-color: #cbd5e1;
    }

    @media (max-width:640px) {
        .pf-header {
            flex-direction: column;
            text-align: center;
            padding: 24px 20px;
        }

        .pf-btn-primary,
        .pf-btn-secondary {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @if($user->isSuperAdmin())
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ \App\Models\Branch::count() }}</div>
                <div class="pf-stat-label">Total Branches</div>
            </div>
            <div class="pf-stat-icon pf-icon-blue">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18" />
                    <path d="M5 21V7l8-4v18" />
                    <path d="M19 21V11l-6-4" />
                </svg>
            </div>
        </div>
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ \App\Models\User::where('role', 'employee')->count() }}</div>
                <div class="pf-stat-label">Total Employees</div>
            </div>
            <div class="pf-stat-icon pf-icon-emerald">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
        </div>
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ \App\Models\Lead::count() }}</div>
                <div class="pf-stat-label">Total Leads</div>
            </div>
            <div class="pf-stat-icon pf-icon-violet">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z" />
                </svg>
            </div>
        </div>
        @elseif($user->isBranchAdmin())
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ $user->branch ? $user->branch->leads->count() : 0 }}</div>
                <div class="pf-stat-label">Branch Leads</div>
            </div>
            <div class="pf-stat-icon pf-icon-blue">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z" />
                </svg>
            </div>
        </div>
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ $user->branch ? \App\Models\User::where('branch_id', $user->branch->id)->where('role', 'employee')->count() : 0 }}</div>
                <div class="pf-stat-label">Branch Employees</div>
            </div>
            <div class="pf-stat-icon pf-icon-emerald">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
        </div>
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ $user->branch ? \App\Models\Ticket::whereHas('lead', fn($q) => $q->where('branch_id', $user->branch->id))->count() : 0 }}</div>
                <div class="pf-stat-label">Branch Tickets</div>
            </div>
            <div class="pf-stat-icon pf-icon-violet">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <path d="M3 10h18" />
                </svg>
            </div>
        </div>
        @else
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ $user->assignedLeads()->count() }}</div>
                <div class="pf-stat-label">Assigned Leads</div>
            </div>
            <div class="pf-stat-icon pf-icon-blue">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z" />
                </svg>
            </div>
        </div>
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ $user->assignedTickets()->count() }}</div>
                <div class="pf-stat-label">Assigned Tickets</div>
            </div>
            <div class="pf-stat-icon pf-icon-emerald">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <path d="M3 10h18" />
                </svg>
            </div>
        </div>
        <div class="pf-stat">
            <div>
                <div class="pf-stat-num">{{ $user->completedTickets()->count() }}</div>
                <div class="pf-stat-label">Completed Tickets</div>
            </div>
            <div class="pf-stat-icon pf-icon-violet">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 12 2 2 4-4" />
                    <circle cx="12" cy="12" r="10" />
                </svg>
            </div>
        </div>
        @endif
    </div>

    <div class="pf-card overflow-hidden">
        <!-- Profile Header -->
        <div class="pf-header">
            <div class="pf-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <div class="pf-name">{{ $user->name }}</div>
                <span class="pf-role-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2 4 6v6c0 5 3.5 8.5 8 10 4.5-1.5 8-5 8-10V6l-8-4Z" />
                    </svg>
                    {{ ucwords(str_replace('_', ' ', $user->role)) }}
                </span>
                @if($user->branch)
                <div class="pf-branch">{{ $user->branch->name }}</div>
                @endif
            </div>
        </div>

        <!-- Profile Form -->
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf

                <div class="pf-section-title">Personal Information</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Name -->
                    <div>
                        <label for="name" class="pf-label">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                            class="pf-input">
                        @error('name')
                        <p class="pf-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="pf-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="pf-input">
                        @error('email')
                        <p class="pf-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mobile -->
                    <div>
                        <label for="mobile" class="pf-label">Mobile Number</label>
                        <input type="text" id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}"
                            placeholder="Not set" class="pf-input">
                        @error('mobile')
                        <p class="pf-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="pf-label">Account Status</label>
                        <input type="text" id="status" value="{{ ucfirst($user->status) }}" disabled
                            class="pf-input">
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="role" class="pf-label">Role</label>
                        <input type="text" id="role" value="{{ ucwords(str_replace('_', ' ', $user->role)) }}" disabled
                            class="pf-input">
                    </div>

                    <!-- Employee Code (if employee) -->
                    @if($user->isEmployee())
                    <div>
                        <label for="employee_code" class="pf-label">Employee Code</label>
                        <input type="text" id="employee_code" value="{{ $user->employee_code }}" disabled
                            class="pf-input">
                    </div>
                    @endif

                    <!-- Designation (if employee) -->
                    @if($user->isEmployee())
                    <div>
                        <label for="designation" class="pf-label">Designation</label>
                        <input type="text" id="designation" value="{{ $user->designation }}" disabled
                            class="pf-input">
                    </div>
                    @endif

                    <!-- Joining Date (if employee/branch admin) -->
                    @if($user->joining_date)
                    <div>
                        <label for="joining_date" class="pf-label">Joining Date</label>
                        <input type="text" id="joining_date" value="{{ $user->joining_date->format('d M Y') }}" disabled
                            class="pf-input">
                    </div>
                    @endif
                </div>

                <!-- Password Section -->
                <div class="mt-10 pt-8 pf-divider">
                    <div class="pf-section-title" style="margin-bottom:4px;">Security</div>
                    <p class="pf-hint">Change your password. Leave blank to keep your current password.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="pf-label">New Password</label>
                            <input type="password" id="password" name="password"
                                placeholder="••••••••" class="pf-input">
                            @error('password')
                            <p class="pf-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="pf-label">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="••••••••" class="pf-input">
                        </div>
                    </div>
                </div>

                <div class="mt-9 pt-6 pf-divider flex flex-col sm:flex-row gap-3">
                    <button type="submit" class="pf-btn-primary">
                        Save Changes
                    </button>
                    <a href="{{ route('dashboard') }}" class="pf-btn-secondary text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection