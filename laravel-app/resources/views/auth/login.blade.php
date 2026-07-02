@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="glass rounded-2xl p-8 shadow-card">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-brand flex items-center justify-center mx-auto mb-4 shadow-brand">
                    <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-muted">Bienvenido de nuevo</h1>
                <p class="text-muted mt-2 text-sm">Ingresa tus credenciales para continuar</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-muted mb-2">Correo electrónico</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-5 h-5 text-muted absolute left-3 top-3"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full bg-white border border-muted/30 rounded-xl py-2.5 pl-10 pr-4 text-muted placeholder-muted/60 focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"
                            placeholder="usuario@ejemplo.com"
                            required
                        >
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-muted mb-2">Contraseña</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-5 h-5 text-muted absolute left-3 top-3"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full bg-white border border-muted/30 rounded-xl py-2.5 pl-10 pr-4 text-muted placeholder-muted/60 focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"
                            placeholder="••••••••"
                            required
                        >
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-primary text-white font-semibold py-3 rounded-xl flex items-center justify-center space-x-2">
                    <span>Iniciar sesión</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
