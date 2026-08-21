@props(['item'])

@php
    $before = media_url($item->photo);
    $after = media_url($item->balasan_foto);
@endphp

<article class="group rounded-2xl border border-outline-variant/60 bg-on-primary overflow-hidden shadow-card hover:shadow-float hover:-translate-y-1 transition-all duration-300 flex flex-col">
    {{-- Foto before/after --}}
    <div class="relative h-48 overflow-hidden bg-surface-container {{ $before && $after ? 'grid grid-cols-2' : '' }}">
        @if ($before && $after)
            <div class="relative">
                <img src="{{ $before }}" alt="Foto sebelum perbaikan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute bottom-2 left-2 rounded-full bg-primary/80 backdrop-blur px-2.5 py-0.5 text-label-sm text-on-primary">Sebelum</span>
            </div>
            <div class="relative border-l border-outline-variant/60">
                <img src="{{ $after }}" alt="Foto sesudah perbaikan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <span class="absolute bottom-2 left-2 rounded-full bg-secondary/90 backdrop-blur px-2.5 py-0.5 text-label-sm text-on-secondary">Sesudah</span>
            </div>
        @elseif ($after)
            <img src="{{ $after }}" alt="Foto tindak lanjut" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <span class="absolute bottom-2 left-2 rounded-full bg-secondary/90 backdrop-blur px-2.5 py-0.5 text-label-sm text-on-secondary">Sesudah</span>
        @elseif ($before)
            <img src="{{ $before }}" alt="Foto pengaduan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <span class="absolute bottom-2 left-2 rounded-full bg-primary/80 backdrop-blur px-2.5 py-0.5 text-label-sm text-on-primary">Sebelum</span>
        @else
            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                <span class="material-symbols-outlined text-[48px] text-primary-fixed-dim">photo_camera</span>
            </div>
        @endif
    </div>

    {{-- Isi --}}
    <div class="p-6 flex flex-col flex-grow">
        <div class="flex items-center justify-between gap-2 mb-3">
            @if ($item->category)
                <span class="inline-flex items-center rounded-full bg-primary-container/70 px-3 py-1 font-label-sm text-label-sm text-primary">{{ $item->category }}</span>
            @endif
            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label-sm text-label-sm {{ $item->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                <span class="material-symbols-outlined text-[14px]">{{ $item->status === 'selesai' ? 'check_circle' : 'pending' }}</span>
                {{ ucfirst($item->status) }}
            </span>
        </div>

        <h3 class="font-headline-md text-headline-md text-primary text-[18px] leading-snug mb-2 line-clamp-2">{{ $item->subject }}</h3>

        <p class="font-body-md text-body-md text-on-surface-variant text-sm leading-relaxed line-clamp-3 mb-4 flex-grow">
            {{ $item->balasan }}
        </p>

        <div class="flex items-center gap-2 text-on-surface-variant mt-auto pt-3 border-t border-outline-variant/50">
            <span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
            <span class="font-label-sm text-label-sm">Respon petugas · {{ $item->updated_at->locale('id')->translatedFormat('d F Y') }}</span>
        </div>
    </div>
</article>
