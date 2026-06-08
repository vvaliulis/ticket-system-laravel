<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Ticket $ticket)
    {
        if ($user->role === 'admin' || $user->role === 'support') {
            return true;
        }

        return $ticket->user_id === $user->id;
    }

    public function create(User $user)
    {
        return $user->role === 'user' || $user->role === 'admin';
    }

    public function update(User $user, Ticket $ticket)
    {
    // Admin gali viską
    if ($user->role === 'admin') {
        return true;
    }

    // Support gali redaguoti visus ticketus
    if ($user->role === 'support') {
        return true;
    }

    // User gali redaguoti tik savo ticketą IR tik kol statusas = new
    return $ticket->user_id === $user->id && $ticket->status === 'new';
    }   


    public function delete(User $user, Ticket $ticket)
    {
        return 
            $user->role === 'admin' || 
            $user->role === 'support' ;
    }


    public function changeStatus(User $user, Ticket $ticket)
    {
        return $user->role === 'support' || $user->role === 'admin';
    }
}
