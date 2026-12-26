@extends('layouts.app')

@section('title', __('Registration'))

@section('content')

<div class="pt-20 lg:pt-24 min-h-screen flex items-center justify-center bg-surface-container/50 px-4">
    <div class="w-full max-w-md">
        <div class="bg-surface rounded-3xl p-12 border border-outline-variant/20 shadow-lg shadow-primary/5">
            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-primary flex items-center justify-center mx-auto mb-4">
                    <span class="text-on-primary font-display font-bold text-xl">Y</span>
                </div>
                <h1 class="font-display text-2xl font-bold text-on-surface text-balance">{{ __('Create an account') }}</h1>
                <p class="text-sm text-on-surface-variant mt-2">{{ __('Join the YOBAKOKO community') }}</p>
            </div>

            {{-- Erreurs --}}
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 bg-error/10 border border-error/20 rounded-xl text-sm text-error space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Formulaire --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-on-surface mb-1">{{ __('Full name') }}</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                        class="w-full px-4 py-3 bg-surface-container border border-outline-variant/30 rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                        placeholder="{{ __('Your full name') }}"
                    >
                </div>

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
                    <label for="village" class="block text-sm font-medium text-on-surface mb-1">{{ __('Village of origin') }} <span class="text-on-surface-variant">({{ __('optional') }})</span></label>
                    <input
                        type="text"
                        id="village"
                        name="village"
                        value="{{ old('village') }}"
                        class="w-full px-4 py-3 bg-surface-container border border-outline-variant/30 rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                        placeholder="{{ __('e.g. Bangangté, Bazou, Bangoua…') }}"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-on-surface mb-1">{{ __('Password') }}</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-surface-container border border-outline-variant/30 rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                        placeholder="{{ __('Minimum 8 characters') }}"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-on-surface mb-1">{{ __('Confirm password') }}</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-surface-container border border-outline-variant/30 rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                        placeholder="{{ __('Confirm your password') }}"
                    >
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-on-primary font-semibold rounded-xl hover:bg-primary-dark transition-colors">
                    {{ __('Create my account') }}
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-on-surface-variant">
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">{{ __('Log in') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
