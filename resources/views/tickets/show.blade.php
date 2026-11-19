@extends('layouts.app')

@section('content')
    @php
        $statusLabels = [
            'open' => 'Terbuka (open)',
            'in_progress' => 'Diproses (in_progress)',
            'resolved' => 'Selesai (resolved)',
        ];
    @endphp

    <h1>{{ $ticket->title }}</h1>

    <dl>
        <dt><strong>Kategori</strong></dt>
        <dd>{{ $ticket->category->name }}</dd>

        <dt><strong>Prioritas</strong></dt>
        <dd>{{ $ticket->priority }}</dd>

        <dt><strong>Status</strong></dt>
        <dd>
            <span class="badge badge-{{ $ticket->status }}">
                {{ $statusLabels[$ticket->status] ?? $ticket->status }}
            </span>
        </dd>
    </dl>

    <p style="white-space: pre-wrap">{{ $ticket->description }}</p>

    <div style="margin-top: 16px;">
        <a href="{{ route('tickets.edit', $ticket) }}">Edit</a> |
        <a href="{{ route('tickets.index') }}">Kembali</a>

        <form method="post" action="{{ route('tickets.destroy', $ticket) }}"
              style="display: inline; margin-left: 12px;"
              onsubmit="return confirm('Hapus tiket ini?')">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </div>
@endsection