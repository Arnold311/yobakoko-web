@extends('layouts.app')

@section('title', __('My profile'))

@section('content')

<div class="pt-20 lg:pt-24 min-h-screen bg-surface-container/30"
     x-data="{
         activeTab: 'profile',
         confirmDelete: false,
         dirty: false,
         submitting: false,
         originalName: {{ Js::from(old('name', $user->name)) }},
         originalVillage: {{ Js::from(old('village', $user->village ?? '')) }},
         name: {{ Js::from(old('name', $user->name)) }},
         village: {{ Js::from(old('village', $user->village ?? '')) }},
         checkDirty() { this.dirty = (this.name !== this.originalName || this.village !== this.originalVillage) }
     }">

    {{-- Toast --}}
    @if (session('success'))
        <div class="fixed top-24 right-4 z-50 animate-slide-in"
             x-data="{ show: true }" x-show="show"
             x-init="setTimeout(() => show = false, 4000)"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-4">
            <div class="flex items-center gap-2 px-4 py-3 bg-surface border border-tertiary/20 rounded-lg text-sm text-tertiary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="max-w-3xl mx-auto px-4 lg:px-8 py-8">

        {{-- Profile header --}}
        <div class="bg-surface rounded-xl border border-outline-variant/10 p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                {{-- Avatar (round, upload on click) --}}
                <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" id="avatar-form" class="shrink-0">
                    @csrf
                    <div class="relative group">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="" class="w-20 h-20 rounded-full object-cover border border-outline-variant/20">
                        @else
                            <div class="w-20 h-20 rounded-full bg-primary flex items-center justify-center">
                                <span class="font-semibold text-2xl text-on-primary leading-none">{{ strtoupper(mb_substr($user->name, 0, 1)) }}{{ strtoupper(mb_substr(str_contains($user->name, ' ') ? substr($user->name, strpos($user->name, ' ') + 1) : '', 0, 1)) }}</span>
                            </div>
                        @endif
                        <label class="absolute inset-0 rounded-full bg-inverse-surface/0 group-hover:bg-inverse-surface/40 flex items-center justify-center cursor-pointer transition-colors" title="{{ __('Change photo') }}">
                            <svg class="w-5 h-5 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden" @change="document.getElementById('avatar-form').submit()">
                        </label>
                    </div>
                </form>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-lg font-semibold text-on-surface truncate">{{ $user->name }}</h1>
                        @if ($user->role === 'admin')
                            <span class="px-1.5 py-0.5 bg-primary/10 text-primary text-xs font-medium rounded">{{ __('Admin') }}</span>
                        @else
                            <span class="px-1.5 py-0.5 bg-surface-container text-on-surface-variant text-xs font-medium rounded">{{ __('Researcher') }}</span>
                        @endif
                    </div>
                    <p class="text-sm text-on-surface-variant mt-0.5">{{ $user->email }}</p>
                    <div class="flex items-center gap-3 mt-1.5 text-xs text-on-surface-variant/60">
                        @if ($user->village)
                            <span class="flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                {{ $user->village }}
                            </span>
                        @endif
                        <span>{{ __('Member since :date', ['date' => $user->created_at->translatedFormat('F Y')]) }}</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-1 sm:self-start">
                    @if ($user->avatar)
                        <form method="POST" action="{{ route('profile.avatar.delete') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 min-h-11 min-w-11 flex items-center justify-center text-on-surface-variant/40 hover:text-error hover:bg-error/5 rounded-lg transition-colors" title="{{ __('Delete photo') }}">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-11 text-sm text-on-surface-variant/60 hover:text-error hover:bg-error/5 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            {{ __('Log out') }}
                        </button>
                    </form>
                </div>

                @error('avatar')
                    <p class="text-xs text-error mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Sidebar + Content --}}
        <div class="flex flex-col lg:flex-row gap-6">

            {{-- Sidebar --}}
            <nav class="lg:w-48 shrink-0">
                <div class="flex lg:flex-col gap-1 overflow-x-auto lg:overflow-visible lg:sticky lg:top-28 pb-2 lg:pb-0">
                    <button @click="activeTab = 'profile'" :class="activeTab === 'profile' ? 'bg-surface-container text-on-surface' : 'text-on-surface-variant hover:bg-surface-container/60'" class="flex items-center gap-2.5 px-3 py-2.5 min-h-11 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        {{ __('Profile') }}
                    </button>
                    <button @click="activeTab = 'security'" :class="activeTab === 'security' ? 'bg-surface-container text-on-surface' : 'text-on-surface-variant hover:bg-surface-container/60'" class="flex items-center gap-2.5 px-3 py-2.5 min-h-11 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        {{ __('Security') }}
                    </button>

                    <div class="hidden lg:block my-2 border-t border-outline-variant/10"></div>

                    <button @click="activeTab = 'danger'" :class="activeTab === 'danger' ? 'bg-error/5 text-error' : 'text-on-surface-variant hover:bg-surface-container/60'" class="flex items-center gap-2.5 px-3 py-2.5 min-h-11 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        {{ __('Danger zone') }}
                    </button>
                </div>
            </nav>

            {{-- Panels --}}
            <div class="flex-1 min-w-0">

                {{-- Tab: Profile --}}
                <div x-show="activeTab === 'profile'" x-transition.opacity.duration.150ms>
                    <div class="bg-surface rounded-xl border border-outline-variant/10">
                        <div class="px-6 py-4 border-b border-outline-variant/10">
                            <h2 class="text-sm font-semibold text-on-surface">{{ __('Personal information') }}</h2>
                            <p class="text-xs text-on-surface-variant/60 mt-0.5">{{ __('Update your name and village of origin.') }}</p>
                        </div>
                        <form method="POST" action="{{ route('profile.update') }}" class="p-6" @submit="submitting = true">
                            @csrf
                            @method('PUT')

                            <div class="grid sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="name" class="block text-xs font-medium text-on-surface-variant mb-1.5">{{ __('Full name') }}</label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        x-model="name"
                                        @input="checkDirty()"
                                        required
                                        class="w-full px-3 py-2 bg-surface border border-outline-variant/20 rounded-lg text-sm text-on-surface placeholder-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors"
                                    >
                                    @error('name')
                                        <p class="mt-1 text-xs text-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-on-surface-variant mb-1.5">{{ __('Email address') }}</label>
                                    <div class="flex items-center gap-2 w-full px-3 py-2 bg-surface-container/30 border border-outline-variant/10 rounded-lg text-sm text-on-surface-variant/50">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        {{ $user->email }}
                                    </div>
                                    <p class="mt-1 text-xs text-on-surface-variant/40">{{ __('Not editable') }}</p>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="village" class="block text-xs font-medium text-on-surface-variant mb-1.5">{{ __('Village of origin') }}</label>
                                    <input
                                        type="text"
                                        id="village"
                                        name="village"
                                        x-model="village"
                                        @input="checkDirty()"
                                        class="w-full px-3 py-2 bg-surface border border-outline-variant/20 rounded-lg text-sm text-on-surface placeholder-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors"
                                        placeholder="{{ __('e.g. Bangangté, Bazou…') }}"
                                    >
                                    @error('village')
                                        <p class="mt-1 text-xs text-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end mt-6 pt-4 border-t border-outline-variant/10">
                                <button
                                    type="submit"
                                    :disabled="!dirty || submitting"
                                    :class="dirty && !submitting ? 'bg-primary text-on-primary hover:bg-primary-dark' : 'bg-surface-container text-on-surface-variant/40 cursor-not-allowed'"
                                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg transition-colors"
                                >
                                    <svg x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    <span x-text="dirty ? '{{ __('Save changes') }}' : '{{ __('No changes to save') }}'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Tab: Security --}}
                <div x-show="activeTab === 'security'" x-transition.opacity.duration.150ms>
                    <div class="bg-surface rounded-xl border border-outline-variant/10">
                        <div class="px-6 py-4 border-b border-outline-variant/10">
                            <h2 class="text-sm font-semibold text-on-surface">{{ __('Change password') }}</h2>
                            <p class="text-xs text-on-surface-variant/60 mt-0.5">{{ __('Protect your account with a strong password of at least 8 characters.') }}</p>
                        </div>
                        <form method="POST" action="{{ route('profile.password') }}" class="p-6 space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="block text-xs font-medium text-on-surface-variant mb-1.5">{{ __('Current password') }}</label>
                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    required
                                    autocomplete="current-password"
                                    class="w-full px-3 py-2 bg-surface border border-outline-variant/20 rounded-lg text-sm text-on-surface placeholder-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors"
                                    placeholder="{{ __('Enter your current password') }}"
                                >
                                @error('current_password')
                                    <p class="mt-1 text-xs text-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="password" class="block text-xs font-medium text-on-surface-variant mb-1.5">{{ __('New password') }}</label>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        required
                                        autocomplete="new-password"
                                        class="w-full px-3 py-2 bg-surface border border-outline-variant/20 rounded-lg text-sm text-on-surface placeholder-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors"
                                        placeholder="{{ __('Minimum 8 characters') }}"
                                    >
                                    @error('password')
                                        <p class="mt-1 text-xs text-error">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-medium text-on-surface-variant mb-1.5">{{ __('Confirm') }}</label>
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        class="w-full px-3 py-2 bg-surface border border-outline-variant/20 rounded-lg text-sm text-on-surface placeholder-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-colors"
                                        placeholder="{{ __('Retype the password') }}"
                                    >
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t border-outline-variant/10">
                                <button type="submit" class="px-4 py-2 bg-primary text-on-primary text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">
                                    {{ __('Update password') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Tab: Danger zone --}}
                <div x-show="activeTab === 'danger'" x-transition.opacity.duration.150ms>
                    <div class="bg-surface rounded-xl border border-error/15">
                        <div class="px-6 py-4 border-b border-error/10">
                            <h2 class="text-sm font-semibold text-error">{{ __('Delete account') }}</h2>
                            <p class="text-xs text-on-surface-variant/60 mt-0.5">{{ __('This action is permanent and irreversible.') }}</p>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start gap-3 p-3 bg-error/5 border border-error/10 rounded-lg mb-5 text-sm">
                                <svg class="w-4 h-4 text-error shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                <p class="text-on-surface-variant text-xs leading-relaxed">{{ __('By deleting your account, you will permanently lose access to your data, conversation history and contributions. This action cannot be undone.') }}</p>
                            </div>

                            <div x-show="!confirmDelete">
                                <button @click="confirmDelete = true" class="px-4 py-2 min-h-11 bg-error/5 text-error text-sm font-medium rounded-lg hover:bg-error/10 transition-colors border border-error/15">
                                    {{ __('I want to delete my account') }}
                                </button>
                            </div>

                            <form x-show="confirmDelete" x-transition method="POST" action="{{ route('profile.destroy') }}" class="space-y-4 pt-4 border-t border-error/10">
                                @csrf
                                @method('DELETE')

                                <p class="text-xs font-medium text-on-surface-variant">{{ __('Confirm by entering your password:') }}</p>

                                <div class="max-w-xs">
                                    <input
                                        type="password"
                                        name="password"
                                        required
                                        placeholder="{{ __('Your password') }}"
                                        class="w-full px-3 py-2 bg-surface border border-error/20 rounded-lg text-sm text-on-surface placeholder-on-surface-variant/40 focus:outline-none focus:border-error focus:ring-1 focus:ring-error/20 transition-colors"
                                    >
                                    @error('password')
                                        <p class="mt-1 text-xs text-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="submit" class="px-4 py-2 min-h-11 bg-error text-white text-sm font-medium rounded-lg hover:bg-error/90 transition-colors">
                                        {{ __('Delete permanently') }}
                                    </button>
                                    <button type="button" @click="confirmDelete = false" class="px-4 py-2 min-h-11 text-sm text-on-surface-variant hover:bg-surface-container rounded-lg transition-colors">
                                        {{ __('Cancel') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    @keyframes slide-in {
        from { opacity: 0; transform: translateX(1rem); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-slide-in { animation: slide-in 0.3s ease-out; }
</style>
@endpush
