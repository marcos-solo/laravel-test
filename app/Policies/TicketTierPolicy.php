<?php

namespace App\Policies;

use App\Models\TicketTier;
use App\Models\User;

class TicketTierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ticket_tier.view_any');
    }

    public function view(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tier.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('ticket_tier.create');
    }

    public function update(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tier.update');
    }

    public function delete(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tier.delete');
    }

    public function publish(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tier.publish');
    }
}
