@extends('layouts.admin')

@section('title', 'Manajemen Admin - Kecamatan Tarakan Barat')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-stack-md mb-stack-lg">
<div>
<h1 class="font-headline-md text-headline-md text-primary mb-1">Manajemen Akun</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kelola akun admin, user, dan super admin.</p>
</div>
<a href="{{ route('admin.manajemen-admin.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-bold text-label-bold rounded-lg hover:bg-primary-container transition-colors w-fit shadow-sm">
<span class="material-symbols-outlined text-[18px]">add</span>
Tambah Akun
</a>
</div>

@if (session('success'))
<div class="mb-stack-md p-stack-md rounded-lg bg-status-success/10 text-status-success border border-status-success/20">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="mb-stack-md p-stack-md rounded-lg bg-status-warning/10 text-status-warning border border-status-warning/20">{{ $errors->first() }}</div>
@endif

<div class="bg-surface-container-lowest border border-border-subtle rounded-lg shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Nama</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Email</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Peran</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Dibuat</th>
<th class="py-3 px-4 font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border-subtle">
@forelse ($items as $item)
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3 px-4 font-label-bold text-label-bold text-on-surface">{{ $item->name }} @if($item->id === auth()->id())<span class="text-on-surface-variant font-normal">(Anda)</span>@endif</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->email }}</td>
<td class="py-3 px-4">
@php
$roleColors = ['super_admin' => 'bg-status-warning/10 text-status-warning', 'admin' => 'bg-primary/10 text-primary', 'user' => 'bg-surface-container-high text-on-surface-variant'];
@endphp
<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $roleColors[$item->role] ?? 'bg-surface-container-high text-on-surface-variant' }}">{{ $item->role }}</span>
</td>
<td class="py-3 px-4 text-on-surface-variant">{{ $item->created_at?->translatedFormat('d M Y') }}</td>
<td class="py-3 px-4 text-right">
<div class="inline-flex items-center gap-1">
<a href="{{ route('admin.manajemen-admin.edit', $item) }}" class="p-1.5 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors" title="Edit"><span class="material-symbols-outlined text-[18px]">edit</span></a>
@if($item->id !== auth()->id())
<form method="POST" action="{{ route('admin.manajemen-admin.destroy', $item) }}" onsubmit="return confirm('Hapus akun ini?');" class="inline">
@csrf @method('DELETE')
<button class="p-1.5 rounded text-on-surface-variant hover:text-status-error hover:bg-surface-container transition-colors" title="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
</form>
@endif
</div>
</td>
</tr>
@empty
<tr><td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada akun.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>

@endsection