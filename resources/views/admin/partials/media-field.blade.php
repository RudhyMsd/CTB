@php
$required = $required ?? false;
$accept = $accept ?? 'image/*';
$help = $help ?? '';
$isImage = str_contains($accept, 'image');
$current = $value ?? null;
@endphp

<div>
    <label class="block font-label-bold text-label-bold text-on-surface mb-1">{{ $label }} @if ($required)<span class="text-status-error">*</span>@endif</label>
    <input
        type="file"
        name="{{ $field }}"
        accept="{{ $accept }}"
        @if ($required && empty($current)) required @endif
        class="w-full px-3 py-2 bg-surface-container-lowest border border-border-subtle rounded font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
    >
    @if ($current)
        <div class="mt-3 flex items-center gap-4">
            @if ($isImage)
                <img src="{{ media_url($current) }}" alt="Pratinjau {{ $label }}" class="h-20 w-32 object-cover rounded border border-border-subtle">
            @else
                <a href="{{ media_url($current) }}" target="_blank" rel="noopener" class="text-sm text-primary underline hover:text-secondary transition-colors">Lihat file saat ini</a>
            @endif
            <label class="flex items-center gap-2 text-sm text-on-surface-variant cursor-pointer select-none">
                <input type="checkbox" name="remove_{{ $field }}" value="1" class="h-4 w-4 rounded border-border-subtle text-status-error focus:ring-status-error">
                Hapus file
            </label>
        </div>
        <p class="mt-1 text-xs text-on-surface-variant">Biarkan kosong untuk mempertahankan file yang ada.</p>
    @else
        <p class="mt-1 text-xs text-on-surface-variant">{{ $help }}</p>
    @endif
</div>
