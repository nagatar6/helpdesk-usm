<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketApiController extends Controller
{
    private function item(Ticket $ticket): array
    {
        return [
            'id' => $ticket->id,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'category_id' => $ticket->category_id,
            'category' => $ticket->category->name,
            'replies_count' => $ticket->replies_count ?? $ticket->replies()->count(),
        ];
    }

    public function index(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:open,in_progress,resolved'],
            'priority' => ['nullable', 'in:low,medium,high'],
        ]);

        $q = trim($f['q'] ?? '');

        $tickets = $request->user()->tickets()
            ->with('category')
            ->withCount('replies')
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', '%' . $q . '%')
                    ->orWhere('description', 'like', '%' . $q . '%');
            }))
            ->when($f['status'] ?? null, fn ($query, $s) => $query->where('status', $s))
            ->when($f['priority'] ?? null, fn ($query, $p) => $query->where('priority', $p))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'data' => $tickets->getCollection()->map(fn ($t) => $this->item($t))->values(),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'total' => $tickets->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        $data['status'] = 'open';
        $ticket = $request->user()->tickets()->create($data);
        $ticket->load('category');

        return response()->json(['data' => $this->item($ticket)], 201);
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->load('category');

        return response()->json(['data' => $this->item($ticket)]);
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);

        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved'],
        ]);

        $ticket->update(['status' => $data['status']]);
        $ticket->load('category');

        return response()->json(['data' => $this->item($ticket)]);
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->delete();

        return response()->json(['deleted' => true]);
    }

    public function summary(Request $request)
    {
        $counts = $request->user()->tickets()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $open = (int) ($counts['open'] ?? 0);
        $inProgress = (int) ($counts['in_progress'] ?? 0);
        $resolved = (int) ($counts['resolved'] ?? 0);

        return response()->json([
            'user' => $request->user()->name,
            'total' => $open + $inProgress + $resolved,
            'by_status' => [
                'open' => $open,
                'in_progress' => $inProgress,
                'resolved' => $resolved,
            ],
        ]);
    }
}