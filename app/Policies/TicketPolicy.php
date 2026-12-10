<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function update(User $user, Ticket $ticket): bool
    {
        return (int) $user->id === (int) $ticket->user_id;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return (int) $user->id === (int) $ticket->user_id;
    }
}
