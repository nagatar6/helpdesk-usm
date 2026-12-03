<?php

namespace App\Http\Controllers;

use App\Models\{Category, Ticket};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    private function validationMessages(): array
    {
        return [
            'category_id.required' => 'Kategori keluhan wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid atau tidak terdaftar.',
            'title.required' => 'Judul tiket wajib diisi.',
            'title.min' => 'Judul tiket minimal harus 5 karakter.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'description.min' => 'Deskripsi masalah minimal harus 10 karakter.',
            'priority.in' => 'Prioritas hanya boleh bernilai low, medium, atau high.',
            'status.in' => 'Status hanya boleh bernilai open, in_progress, atau resolved.',
        ];
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:open,in_progress,resolved'],
        ]);

        $q = trim($filters['q'] ?? '');
        $categoryId = $filters['category_id'] ?? null;
        $statusFilter = $filters['status'] ?? null;

        $tickets = $request->user()->tickets()->with('category')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%' . $q . '%'))
            ->when($categoryId, fn ($query, $id) => $query->where('category_id', $id))
            ->when($statusFilter, fn ($query, $s) => $query->where('status', $s))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $counts = $request->user()->tickets()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusSummary = [
            'open' => (int) ($counts['open'] ?? 0),
            'in_progress' => (int) ($counts['in_progress'] ?? 0),
            'resolved' => (int) ($counts['resolved'] ?? 0),
        ];

        $categories = Category::orderBy('name')->get();
        $selectedCategory = $categoryId ? $categories->firstWhere('id', (int) $categoryId) : null;

        return view('tickets.index', compact(
            'tickets',
            'q',
            'categories',
            'categoryId',
            'statusFilter',
            'selectedCategory',
            'statusSummary'
        ));
    }

    public function create()
    {
        $ticket = new Ticket(['priority' => 'medium', 'status' => 'open']);
        $categories = Category::orderBy('name')->get();

        return view('tickets.create', compact('ticket', 'categories'));
    }

    private function rules(bool $updating = false): array
    {
        $rules = [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
        ];

        if ($updating) {
            $rules['status'] = ['required', 'in:open,in_progress,resolved'];
        }

        return $rules;
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->validationMessages());
        $data['status'] = 'open';

        $ticket = $request->user()->tickets()->create($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->load(['category', 'replies.user']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $categories = Category::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->update($request->validate($this->rules(true), $this->validationMessages()));

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Tiket dihapus.');
    }

    public function profil()
    {
        $user = auth()->user();
        $pelapor = [
            'nama' => $user ? $user->name : 'Bima Saputra',
            'prodi' => 'Program Studi Teknologi Informasi',
            'jenis_masalah' => [
                'Gangguan koneksi Wi-Fi dan jaringan kampus',
                'Kerusakan perangkat keras komputer dan proyektor laboratorium',
                'Kendala akses akun portal akademik dan email institusi',
            ],
        ];

        return view('tickets.profil', compact('pelapor'));
    }
}