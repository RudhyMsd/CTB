@extends('layouts.admin')

@section('title', 'Masuk ke Panel Administrasi - Kecamatan Tarakan Barat')

@section('content')

<div class="min-h-screen w-full flex items-center justify-center p-4">
<div class="w-full max-w-md">
<!-- Logo and Branding Container -->
<div class="flex flex-col items-center mb-stack-lg text-center">
@php $loginLogo = \App\Models\Setting::where('key', 'logo')->value('value'); @endphp
@if ($loginLogo)
<div class="w-20 h-20 flex items-center justify-center mb-stack-md">
<img src="{{ media_url($loginLogo) }}" alt="Logo Kecamatan Tarakan Barat" class="w-20 h-20 object-contain">
</div>
@else
<div aria-hidden="true" class="w-16 h-16 rounded-full bg-primary-container flex items-center justify-center mb-stack-md shadow-sm border border-border-subtle">
<span class="material-symbols-outlined text-on-primary text-[32px]">account_balance</span>
</div>
@endif
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Tarakan Barat</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-stack-xs">Panel Administrasi Sistem</p>
</div>
<!-- Login Card -->
<div class="bg-surface-container-lowest rounded-xl border border-border-subtle shadow-[0_2px_4px_rgba(0,32,69,0.05)] p-stack-lg">
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-stack-md">Masuk ke Panel Administrasi</h2>
<form action="{{ route('admin.login.attempt') }}" class="space-y-stack-md" method="POST">
@csrf

@if ($errors->any())
<div class="p-stack-sm bg-error-container rounded border border-error-alert/30">
<p class="font-body-sm text-body-sm text-on-error-container">{{ $errors->first() }}</p>
</div>
@endif
<!-- Username / Email Field -->
<div>
<label class="block font-label-bold text-label-bold text-on-surface mb-stack-xs" for="email">Alamat Email</label>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-[20px]">person</span>
</div>
<input class="block w-full pl-10 pr-3 py-2 border border-border-subtle rounded bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm font-body-md transition-colors" id="email" name="email" placeholder="admin@tarakanbarat.go.id" required="" type="email"/>
</div>
</div>
<!-- Password Field -->
<div>
<div class="flex items-center justify-between mb-stack-xs">
<label class="block font-label-bold text-label-bold text-on-surface" for="password">Kata Sandi</label>
<a class="font-body-sm text-body-sm text-primary hover:text-primary-fixed-dim transition-colors" href="#">Lupa Kata Sandi?</a>
</div>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-[20px]">lock</span>
</div>
<input class="block w-full pl-10 pr-10 py-2 border border-border-subtle rounded bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm font-body-md transition-colors" id="password" name="password" placeholder="••••••••" required="" type="password"/>
<button aria-label="Toggle password visibility" type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-on-surface transition-colors">
<span id="passwordEyeIcon" class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<!-- Remember Me -->
<div class="flex items-center pt-stack-xs">
<input class="h-4 w-4 text-primary focus:ring-primary border-border-subtle rounded bg-surface-container-lowest cursor-pointer" id="remember_me" name="remember_me" type="checkbox"/>
<label class="ml-2 block font-body-md text-body-md text-on-surface-variant cursor-pointer" for="remember_me">
                        Ingat sesi saya
                    </label>
</div>
<!-- Submit Button -->
<div class="pt-stack-sm">
<button class="w-full flex justify-center items-center py-2 px-4 border border-transparent rounded bg-primary text-on-primary font-label-bold text-label-bold hover:bg-sidebar-navy/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors shadow-sm" type="submit">
                        Masuk
                        <span class="material-symbols-outlined ml-2 text-[20px]">arrow_forward</span>
</button>
</div>
</form>
<!-- Security Notice -->
<div class="mt-stack-lg p-stack-sm bg-surface-container-low rounded border border-border-subtle flex items-start space-x-3">
<span class="material-symbols-outlined text-status-warning text-[20px] mt-0.5">security</span>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Sistem ini merupakan fasilitas resmi Pemerintah Kecamatan Tarakan Barat. Akses tidak sah atau penyalahgunaan sistem akan ditindak sesuai hukum yang berlaku.
                </p>
</div>
</div>
<!-- Footer -->
<div class="mt-stack-lg text-center font-body-sm text-body-sm text-on-surface-variant">
            © 2024 Pemerintah Kecamatan Tarakan Barat.<br/>Seluruh hak cipta dilindungi.
        </div>
</div>
</div>

<script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('passwordEyeIcon');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        }
    </script>
@endsection
