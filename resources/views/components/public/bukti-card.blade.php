@props(['item'])

@php
    $before = media_url($item->photo);
    $after = media_url($item->balasan_foto);
@endphp

<article class="group h-full rounded-2xl border border-outline-variant/60 bg-on-primary overflow-hidden shadow-card hover:shadow-float hover:-translate-y-1 transition-all duration-300 flex flex-col">
    {{-- Foto before/after --}}
    <div class="relative h-48 shrink-0 overflow-hidden bg-surface-container {{ $before && $after ? 'grid grid-cols-2' : '' }}">
        @if ($before && $after)
            <div class="relative h-48">
                <img src="{{ $before }}" alt="Foto sebelum perbaikan" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute bottom-2 left-2 z-20 rounded-full bg-primary shadow-sm px-2.5 py-0.5 text-label-sm text-on-primary">Sebelum</span>
            </div>
            <div class="relative h-48 border-l border-outline-variant/60">
                <img src="{{ $after }}" alt="Foto sesudah perbaikan" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute bottom-2 left-2 z-20 rounded-full bg-secondary shadow-sm px-2.5 py-0.5 text-label-sm text-on-secondary">Sesudah</span>
            </div>
        @elseif ($after)
            <img src="{{ $after }}" alt="Foto tindak lanjut" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <span class="absolute bottom-2 left-2 z-20 rounded-full bg-secondary shadow-sm px-2.5 py-0.5 text-label-sm text-on-secondary">Sesudah</span>
        @elseif ($before)
            <img src="{{ $before }}" alt="Foto pengaduan" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <span class="absolute bottom-2 left-2 z-20 rounded-full bg-primary shadow-sm px-2.5 py-0.5 text-label-sm text-on-primary">Sebelum</span>
        @else
            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                <span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">photo_camera</span>
            </div>
        @endif
    </div>

    {{-- Isi --}}
    <div class="p-6 flex flex-col flex-grow min-h-0 overflow-hidden">
        <div class="flex items-center justify-between gap-2 mb-3">
            @if ($item->category)
                <span class="inline-flex items-center rounded-full bg-primary-container/70 px-3 py-1 font-label-sm text-label-sm text-primary">{{ $item->category }}</span>
            @endif
            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label-sm text-label-sm {{ $item->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                <span class="material-symbols-outlined text-[14px]">{{ $item->status === 'selesai' ? 'check_circle' : 'pending' }}</span>
                {{ ucfirst($item->status) }}
            </span>
        </div>

        <h3 class="font-headline-md text-headline-md text-primary text-[18px] leading-snug mb-3 line-clamp-2">{{ $item->subject }}</h3>

        <div class="mt-auto">
            <div class="flex items-center gap-1.5 mb-2">
                <span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
                <span class="font-label-bold text-label-bold text-secondary uppercase tracking-widest">Respons Petugas</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">· {{ $item->updated_at->locale('id')->translatedFormat('d F Y') }}</span>
            </div>
            <p class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 font-body-md text-body-md text-sm leading-relaxed text-emerald-900 line-clamp-3">
                {{ $item->balasan }}
            </p>
        </div>
    </div>
</article>
