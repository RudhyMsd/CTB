@extends('layouts.admin')

@section('title', 'Log Aktivitas - Kecamatan Tarakan Barat')

@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-stack-lg gap-4">
<div>
<h1 class="font-headline-md text-headline-md text-on-surface mb-1">Log Aktivitas</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pantau seluruh tindakan administratif dalam sistem untuk keperluan audit.</p>
</div>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('admin.activity') }}" class="bg-surface-container-lowest border border-border-subtle rounded-lg p-4 mb-stack-lg flex flex-wrap gap-4 items-end">
<div class="flex-1 min-w-[200px]">
<label class="block font-label-bold text-body-sm text-on-surface mb-2">Cari</label>
<input name="q" value="{{ request('q') }}" class="w-full px-4 py-2 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Deskripsi atau IP address..."/>
</div>
<div class="flex-1 min-w-[150px]">
<label class="block font-label-bold text-body-sm text-on-surface mb-2">Role Pengguna</label>
<select name="role" class="w-full px-4 py-2 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary">
<option value="">Semua Role</option>
<option value="super_admin" @selected(request('role') === 'super_admin')>Super Admin</option>
<option value="admin" @selected(request('role') === 'admin')>Admin Konten</option>
<option value="user" @selected(request('role') === 'user')>User Penulis</option>
</select>
</div>
<div class="flex-1 min-w-[150px]">
<label class="block font-label-bold text-body-sm text-on-surface mb-2">Jenis Aksi</label>
<select name="action" class="w-full px-4 py-2 bg-surface-container-lowest border border-border-subtle rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary">
<option value="">Semua Aksi</option>
<option value="create" @selected(request('action') === 'create')>Create</option>
<option value="update" @selected(request('action') === 'update')>Update</option>
<option value="delete" @selected(request('action') === 'delete')>Delete</option>
<option value="read" @selected(request('action') === 'read')>Read</option>
</select>
</div>
<button type="submit" class="px-4 py-2 bg-primary text-on-primary font-label-bold text-body-sm rounded-lg hover:bg-primary-container transition-colors h-[38px]">Terapkan Filter</button>
@if(request()->hasAny(['q','role','action']))
<a href="{{ route('admin.activity') }}" class="px-4 py-2 bg-surface-container-low text-on-surface border border-border-subtle rounded-lg font-label-bold text-body-sm hover:bg-surface-variant transition-colors h-[38px] flex items-center">Reset</a>
@endif
</form>

<!-- Data Table -->
<div class="bg-surface-container-lowest border border-border-subtle rounded-lg overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-border-subtle">
<th class="py-3 px-4 font-label-bold text-body-sm text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Waktu</th>
<th class="py-3 px-4 font-label-bold text-body-sm text-on-surface-variant uppercase tracking-wider">Pengguna</th>
<th class="py-3 px-4 font-label-bold text-body-sm text-on-surface-variant uppercase tracking-wider">Role</th>
<th class="py-3 px-4 font-label-bold text-body-sm text-on-surface-variant uppercase tracking-wider">Aksi</th>
<th class="py-3 px-4 font-label-bold text-body-sm text-on-surface-variant uppercase tracking-wider">Detail</th>
<th class="py-3 px-4 font-label-bold text-body-sm text-on-surface-variant uppercase tracking-wider text-right">IP Address</th>
</tr>
</thead>
<tbody class="font-body-sm text-body-sm text-on-surface divide-y divide-border-subtle">
@forelse ($logs as $log)
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-3 px-4 whitespace-nowrap">
<div class="font-data-mono text-data-mono">{{ $log->created_at?->translatedFormat('d M Y') }}</div>
<div class="text-on-surface-variant text-[11px">{{ $log->created_at?->translatedFormat('H:i:s') }}</div>
</td>
<td class="py-3 px-4 font-medium">{{ $log->author?->name ?? 'System' }}</td>
<td class="py-3 px-4">
@php
$roleColors = ['super_admin' => 'bg-status-warning/10 text-status-warning', 'admin' => 'bg-primary/10 text-primary', 'user' => 'bg-surface-container-high text-on-surface-variant'];
@endphp
<span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $roleColors[$log->role] ?? 'bg-surface-container-high text-on-surface-variant' }}">{{ ucwords(str_replace('_', ' ', $log->role ?? 'system')) }}</span>
</td>
<td class="py-3 px-4">
<div class="flex items-center gap-2">
@php
$icons = ['create' => ['add_circle', 'text-primary'], 'update' => ['edit', 'text-secondary'], 'delete' => ['delete', 'text-status-error'], 'read' => ['visibility', 'text-on-surface-variant']];
$ic = $icons[$log->action] ?? ['history', 'text-on-surface-variant'];
@endphp
<span class="material-symbols-outlined text-[16px] {{ $ic[1] }}">{{ $ic[0] }}</span>
<span class="font-medium capitalize">{{ $log->action }}</span>
</div>
</td>
<td class="py-3 px-4">
<div class="truncate max-w-[220px]" title="{{ $log->description }}">{{ $log->description }}</div>
<div class="text-on-surface-variant text-[11px] uppercase">{{ str_replace('_', ' ', $log->module) }}</div>
</td>
<td class="py-3 px-4 text-right font-data-mono text-data-mono text-on-surface-variant">{{ $log->ip_address ?? '-' }}</td>
</tr>
@empty
<tr><td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada aktivitas.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="px-4 py-3 border-t border-border-subtle bg-surface-container-lowest flex items-center justify-between flex-wrap gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan {{ $logs->firstItem() ?? 0 }}-{{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} log</span>
{{ $logs->links() }}
</div>
</div>

@endsection