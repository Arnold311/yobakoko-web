<div class="bg-inverse-surface text-inverse-on-surface">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            {{-- Colonne 1 : Marque --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center">
                        <span class="text-on-primary font-display font-bold text-lg">Y</span>
                    </div>
                    <span class="font-display font-bold text-xl tracking-tight">YOBAKOKO</span>
                </div>
                <p class="text-sm text-inverse-on-surface/70 leading-relaxed max-w-xs">
                    {{ __('Digital preservation of Ndab intangible cultural heritage from the Nde department, West Cameroon.') }}
                </p>
            </div>

            {{-- Colonne 2 : Navigation --}}
            <div>
                <h4 class="font-display font-semibold text-sm uppercase tracking-wider mb-4 text-inverse-on-surface/50">{{ __('Navigation') }}</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-sm text-inverse-on-surface/70 hover:text-secondary-container transition-colors">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('chat') }}" class="text-sm text-inverse-on-surface/70 hover:text-secondary-container transition-colors">{{ __('Ndab Agent') }}</a></li>
                    <li><a href="{{ route('explorer') }}" class="text-sm text-inverse-on-surface/70 hover:text-secondary-container transition-colors">{{ __('Explore Ndab') }}</a></li>
                    <li><a href="{{ route('about') }}" class="text-sm text-inverse-on-surface/70 hover:text-secondary-container transition-colors">{{ __('About the project') }}</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : Projet --}}
            <div>
                <h4 class="font-display font-semibold text-sm uppercase tracking-wider mb-4 text-inverse-on-surface/50">{{ __('Research project') }}</h4>
                <ul class="space-y-2 text-sm text-inverse-on-surface/70">
                    <li>Pr. Kenmogne Edith Belise</li>
                    <li>Pr. Roger Nkambou</li>
                    <li>Pr. Clementin Tayou Djamegni</li>
                    <li>Pr. Lendja Ngnemzue Ange Bergson</li>
                    <li>M. Dongmo Arnold Jospin</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-inverse-on-surface/10 flex flex-col sm:flex-row justify-between items-center gap-2">
            <p class="text-xs text-inverse-on-surface/40">&copy; {{ date('Y') }} YOBAKOKO. {{ __('Cultural Heritage Ndab.') }}</p>
            <p class="text-xs text-inverse-on-surface/40">{{ __('Nde department, West Cameroon') }}</p>
        </div>
    </div>
</div>
