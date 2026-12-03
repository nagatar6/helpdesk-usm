@extends('layouts.app')

@section('content')
    @php
        $statusLabels = [
            'open' => 'Terbuka (open)',
            'in_progress' => 'Diproses (in_progress)',
            'resolved' => 'Selesai (resolved)',
        ];
    @endphp

    <h1>Daftar tiket</h1>

    <div class="summary-box">
        <strong>Ringkasan Status (Seluruh Tiket):</strong>
        <span class="badge badge-open">Terbuka: {{ $statusSummary['open'] }}</span>
        <span class="badge badge-in_progress">Diproses: {{ $statusSummary['in_progress'] }}</span>
        <span class="badge badge-resolved">Selesai: {{ $statusSummary['resolved'] }}</span>
    </div>

    <p><a href="{{ route('tickets.create') }}">+ Buat Tiket Baru</a></p>

    <form method="get" action="{{ route('tickets.index') }}">
        <label>
            Cari judul
            <input name="q" value="{{ $q }}" maxlength="120" placeholder="Kata kunci judul...">
        </label>

        <label>
            Filter kategori
            <select name="category_id">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Filter status
            <select name="status">
                <option value="">Semua status</option>
                @foreach($statusLabels as $key => $label)
                    <option value="{{ $key }}" @selected(($statusFilter ?? '') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </label>

        <button type="submit">Cari / Filter</button>
        @if($q !== '' || $categoryId || ($statusFilter ?? '') !== '')
            <a href="{{ route('tickets.index') }}">Reset</a>
        @endif
    </form>

    @if($selectedCategory)
        <p><strong>Kategori terpilih:</strong> {{ $selectedCategory->name }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Prioritas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                    <td>{{ $ticket->category->name }}</td>
                    <td>{{ $ticket->priority }}</td>
                    <td>
                        <span class="badge badge-{{ $ticket->status }}">
                            {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada tiket yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah hasil: {{ $tickets->total() }} (Halaman {{ $tickets->currentPage() }} dari {{ $tickets->lastPage() }})</p>

    <div>
        @if($tickets->previousPageUrl())
            <a href="{{ $tickets->previousPageUrl() }}">Sebelumnya</a>
        @endif
        @if($tickets->nextPageUrl())
            <a href="{{ $tickets->nextPageUrl() }}">Berikutnya</a>
        @endif
    </div>
@endsection