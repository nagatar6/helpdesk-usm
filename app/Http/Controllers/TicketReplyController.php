<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:1500'],
        ], [
            'body.required' => 'Isi balasan tiket wajib diisi.',
            'body.min' => 'Isi balasan minimal harus 3 karakter.',
            'body.max' => 'Isi balasan maksimal 1500 karakter.',
        ]);

        $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'body' => trim($data['body']),
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Balasan berhasil dikirim.');
    }
}