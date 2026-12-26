<nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md border-b transition-all duration-300"
     :class="scrolled ? 'bg-surface/95 border-outline-variant/30 shadow-md shadow-primary/10' : 'bg-surface/80 border-outline-variant/10 shadow-sm shadow-primary/5'"
     x-data="{ mobileOpen: false, scrolled: false }"
     @scroll.window="scrolled = (window.scrollY > 40)">
    <div class="{{ request()->routeIs('chat') ? 'px-4 lg:px-6' : 'max-w-7xl mx-auto px-4 lg:px-8' }}">
        <div class="flex items-center justify-between h-16 lg:h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-cta flex items-center justify-center shadow-sm shadow-primary/20">
                    <span class="text-on-primary font-display font-bold text-lg">Y</span>
                </div>
                <div class="hidden sm:block">
                    <span class="font-display font-bold text-xl text-primary tracking-tight">YOBAKOKO</span>
                    <span class="block text-xs text-on-surface-variant -mt-1">Patrimoine Ndab</span>
                </div>
            </a>

            {{-- Navigation desktop (masquee sur la page chat) --}}
            @if (! request()->routeIs('chat'))
            <div class="hidden uppercase lg:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-sm font-medium text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('home') ? 'text-primary' : '' }}">
                    {{ __('Home') }}
                </a>
                <a href="{{ route('chat') }}" class="text-sm font-medium text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('chat') ? 'text-primary' : '' }}">
                    {{ __('Ndab Agent') }}
                </a>
                <a href="{{ route('explorer') }}" class="text-sm font-medium text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('explorer') ? 'text-primary' : '' }}">
                    {{ __('Explorer') }}
                </a>
                <a href="{{ route('about') }}" class="text-sm font-medium text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-primary' : '' }}">
                    {{ __('About') }}
                </a>
            </div>
            @endif

            {{-- Actions --}}
            <div class="flex items-center gap-2">
                @auth
                    @if (! request()->routeIs('chat'))
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin') }}" class="hidden lg:inline-flex p-2 rounded-lg text-on-surface-variant/50 hover:text-primary hover:bg-surface-container transition-colors {{ request()->routeIs('admin') ? 'text-primary bg-surface-container' : '' }}" title="{{ __('Administration') }}" aria-label="{{ __('Administration') }}">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </a>
                        @endif

                        <a href="{{ route('profile') }}" class="hidden lg:inline-flex items-center gap-2 px-2 py-1.5 rounded-lg transition-colors {{ request()->routeIs('profile') ? 'bg-surface-container' : 'hover:bg-surface-container' }}" title="{{ __('My profile') }}">
                            @if (auth()->user()->avatar)
                                <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="" class="w-7 h-7 rounded-lg object-cover">
                            @else
                                <div class="w-7 h-7 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <span class="font-display font-bold text-xs text-primary">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <span class="text-sm font-medium {{ request()->routeIs('profile') ? 'text-primary' : 'text-on-surface-variant' }}">{{ auth()->user()->name }}</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="hidden lg:inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-on-surface-variant hover:text-error rounded-lg hover:bg-error/10 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                {{ __('Log out') }}
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hidden lg:inline-flex items-center px-3 py-2 text-sm font-medium text-on-surface-variant hover:text-primary rounded-lg hover:bg-surface-container transition-colors">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 bg-gradient-cta text-on-primary text-sm font-semibold rounded-xl hover:opacity-90 transition-opacity shadow-sm shadow-primary/20">
                        {{ __('Sign up') }}
                    </a>
                @endauth

                {{-- Mobile menu button --}}
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors" :aria-label="mobileOpen ? 'Fermer le menu' : 'Ouvrir le menu'" aria-expanded="false" :aria-expanded="mobileOpen.toString()">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="lg:hidden border-t border-outline-variant/30 bg-surface">
        <div class="px-4 py-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
                {{ __('Home') }}
            </a>
            <a href="{{ route('chat') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('chat') ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
                {{ __('Ndab Agent') }}
            </a>
            <a href="{{ route('explorer') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('explorer') ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
                {{ __('Explorer') }}
            </a>
            <a href="{{ route('about') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('about') ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
                {{ __('About') }}
            </a>

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('admin') ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        {{ __('Administration') }}
                    </a>
                @endif

                <div class="pt-3 mt-3 border-t border-outline-variant/20">
                    <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('profile') ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        @if (auth()->user()->avatar)
                            <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="" class="w-8 h-8 rounded-lg object-cover">
                        @else
                            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="font-display font-bold text-sm text-primary">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        {{ __('My profile') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-3 rounded-xl text-sm font-medium text-error hover:bg-error/10 transition-colors">
                            {{ __('Log out') }}
                        </button>
                    </form>
                </div>
            @else
                <div class="pt-3 mt-3 border-t border-outline-variant/20 space-y-1">
                    <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-sm font-medium text-on-surface-variant hover:bg-surface-container">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="block px-4 py-3 bg-primary text-on-primary text-sm font-semibold rounded-xl text-center">
                        {{ __('Sign up') }}
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
