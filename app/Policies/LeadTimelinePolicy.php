<?php

namespace App\Policies;

use App\Models\LeadTimeline;
use App\Models\User;

class LeadTimelinePolicy
{
    /**
     * Determine whether the user can view the model.
     * 
     * Anyone can view lead timelines if they can view the lead.
     */
    public function view(User $user, LeadTimeline $timeline): bool
    {
        // Users can view timelines for leads they have access to
        // This is controlled at the lead level
        return true;
    }

    /**
     * Determine whether the user can view any lead timelines.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Timeline entries should not be manually created/updated/deleted by users.
     * They are created automatically by the system when lead-related actions occur.
     */
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, LeadTimeline $timeline): bool
    {
        return false;
    }

    public function delete(User $user, LeadTimeline $timeline): bool
    {
        return false;
    }

    public function restore(User $user, LeadTimeline $timeline): bool
    {
        return false;
    }

    public function forceDelete(User $user, LeadTimeline $timeline): bool
    {
        return false;
    }
}
