<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    use AuthorizesRequests;
    //Read
    public function index()
    {
        $tickets = Ticket::with(['category', 'user', 'comments.user'])->get();
        return view('tickets.index', compact('tickets'));
    }
    //Create
    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required|exists:categories,id',
            'comment' => 'required|string'
        ]);

        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->comment, // komentaras = aprašymas
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'status' => 'new',
        ]);

        $ticket->comments()->create([
            'text' => $request->comment,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tickets.index');
    }
    //update
    public function edit(Ticket $ticket)
    {
        $categories = Category::all();
        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        $ticket->update($request->all());

        return redirect()->route('tickets.index');
    }
    //delete
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index');
    }



    public function updateStatus(Request $request, Ticket $ticket)
    {
    // Išsaugome seną statusą
        $oldStatus = $ticket->status;

    // Atnaujiname statusą
        $ticket->status = $request->status;
        $ticket->save();

    // Jei support pakeitė iš NEW į IN_PROGRESS → siųsti email useriui
        if ($oldStatus === 'new' && $ticket->status === 'in_progress') {
            Mail::to($ticket->user->email)->send(new \App\Mail\TicketStatusUpdated($ticket));
        }

        return redirect()->route('tickets.index')->with('success', 'Statusas atnaujintas!');
    }
}