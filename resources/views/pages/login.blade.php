@extends('layouts.app')

@section('title', __('Login'))

@section('content')

<div class="pt-20 lg:pt-24 min-h-screen flex items-center justify-center bg-surface-container/50 px-4">
    <div class="w-full max-w-md">
        <div class="bg-surface rounded-3xl p-12 border border-outline-variant/20 shadow-lg shadow-primary/5">
            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-primary flex items-center justify-center mx-auto mb-4">
                    <span class="text-on-primary font-display font-bold text-xl">Y</span>
                </div>
                <h1 class="font-display text-2xl font-bold text-on-surface text-balance">{{ __('Login') }}</h1>
                <p class="text-sm text-on-surface-variant mt-2">{{ __('Access your YOBAKOKO space') }}</p>
            </div>

            {{-- Erreurs globales --}}
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 bg-error/10 border border-error/20 rounded-xl text-sm text-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Formulaire --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-on-surface mb-1">{{ __('Email address') }}</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="w-full px-4 py-3 bg-surface-container border border-outline-variant/30 rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                        placeholder="votre@email.com"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-on-surface mb-1">{{ __('Password') }}</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-4 py-3 bg-surface-container border border-outline-variant/30 rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                        placeholder="Votre mot de passe"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                        <input type="checkbox" name="remember" class="rounded border-outline-variant text-primary focus:ring-primary/20">
                        {{ __('Remember me') }}
                    </label>
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-on-primary font-semibold rounded-xl hover:bg-primary-dark transition-colors">
                    {{ __('Log in') }}
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-on-surface-variant">
                    {{ __('No account yet?') }}
                    <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">{{ __('Sign up') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
