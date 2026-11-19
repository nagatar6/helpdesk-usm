@csrf

<label>
    Judul
    <input name="title" value="{{ old('title', $ticket->title) }}" minlength="5" maxlength="120" required>
</label>
@error('title')<p class="error">{{ $message }}</p>@enderror

<label>
    Kategori
    <select name="category_id" required>
        <option value="">Pilih kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected((string) old('category_id', $ticket->category_id) === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</label>
@error('category_id')<p class="error">{{ $message }}</p>@enderror

<label>
    Deskripsi
    <textarea name="description" rows="4" minlength="10" maxlength="2000" required>{{ old('description', $ticket->description) }}</textarea>
</label>
@error('description')<p class="error">{{ $message }}</p>@enderror

<label>
    Prioritas
    <select name="priority">
        @php
            $priorityLabels = [
                'low' => 'low — Rendah (tidak menghambat aktivitas utama)',
                'medium' => 'medium — Sedang (mengganggu sebagian layanan)',
                'high' => 'high — Tinggi (layanan lumpuh / mendesak)',
            ];
        @endphp
        @foreach($priorityLabels as $value => $label)
            <option value="{{ $value }}" @selected(old('priority', $ticket->priority) === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
</label>
@error('priority')<p class="error">{{ $message }}</p>@enderror

@if($ticket->exists)
    <label>
        Status
        <select name="status">
            @foreach(['open', 'in_progress', 'resolved'] as $status)
                <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
    </label>
    @error('status')<p class="error">{{ $message }}</p>@enderror
@endif

<button type="submit">Simpan</button>