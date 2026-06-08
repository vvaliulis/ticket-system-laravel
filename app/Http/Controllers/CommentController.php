<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SupportReplied;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'text' => 'required'
        ]);

        $ticket->comments()->create([
            'text' => $request->text,
            'user_id' => auth()->id(),
        ]);

        // SUPPORT arba ADMIN → siųsti email USERIUI
        if (in_array(auth()->user()->role, ['support', 'admin'])) {
            Mail::to($ticket->user->email)->send(new SupportReplied($ticket));
        }

        return back();
    }

    public function reply(Request $request, Ticket $ticket)
    {
        // Tikriname teises
        if (!in_array(auth()->user()->role, ['support', 'admin', 'user'])) {
            abort(403, 'Neturi teisės atsakyti.');
        }

        $request->validate([
            'text' => 'required|string'
        ]);

        // Sukuriamas komentaras
        $ticket->comments()->create([
            'text' => $request->text,
            'user_id' => auth()->id(),
        ]);

        // EMAIL LOGIKA

        // SUPPORT arba ADMIN → siųsti email USERIUI
        if (in_array(auth()->user()->role, ['support', 'admin'])) {
            Mail::to($ticket->user->email)->send(new SupportReplied($ticket));
        }

        // USER → siųsti email SUPPORTUI
        if (auth()->user()->role === 'user') {
            Mail::to('support@gmail.com')->send(new SupportReplied($ticket));
        }

        return back()->with('success', 'Komentaras pridėtas!');
    }
}
