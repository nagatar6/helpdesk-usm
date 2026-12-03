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

    <hr style="margin: 24px 0;">

    <h2>Riwayat Balasan ({{ $ticket->replies->count() }})</h2>

    @forelse($ticket->replies as $reply)
        <div style="border: 1px solid #ddd; padding: 10px 14px; margin-bottom: 10px; border-radius: 4px;">
            <div style="font-size: 13px; color: #555; margin-bottom: 4px;">
                <strong>{{ $reply->user->name }}</strong> • {{ $reply->created_at->format('d M Y H:i') }}
            </div>
            <p style="margin: 0; white-space: pre-wrap;">{{ $reply->body }}</p>
        </div>
    @empty
        <p style="color: #666;">Belum ada balasan pada tiket ini.</p>
    @endforelse

    <form method="post" action="{{ route('tickets.replies.store', $ticket) }}" style="margin-top: 16px;">
        @csrf
        <label>
            Tambah Balasan / Catatan Tindak Lanjut
            <textarea name="body" rows="3" minlength="3" maxlength="1500" required placeholder="Tulis balasan atau progres penanganan...">{{ old('body') }}</textarea>
        </label>
        @error('body')<p class="error">{{ $message }}</p>@enderror
        <button type="submit">Kirim Balasan</button>
    </form>
@endsection