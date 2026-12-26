@extends('layouts.app')

@section('title', 'Explorer les Ndab')
@section('description', 'Parcourez le catalogue des Ndab par theme, chefferie et source. Decouvrez les liens entre les lignees du departement du Nde.')

@section('content')

<div class="pt-20 lg:pt-24" x-data="explorerApp()" x-init="fetchNdabs()">
    {{-- Header --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('image/closeup-african-american-male-content-creator-writing-post-social-media-computer-keyboard-home-living-room-selective-focus-man-hands-working-remote-typing-blog-article.jpg') }}" alt="" class="w-full h-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-primary-dark/85"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 lg:px-8 py-16">
            <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary text-primary-dark text-xs font-bold tracking-wider uppercase mb-4">
                Catalogue
            </span>
            <h1 class="heading-sans font-bold text-3xl sm:text-4xl lg:text-5xl mb-3 text-balance text-white">Explorer les <span class="text-secondary">Ndab</span></h1>
            <p class="text-white/70 max-w-2xl leading-relaxed">
                Parcourez le catalogue des noms de gratitude Ndab recoltes sur le terrain (source primaire) et dans les documents (source secondaire). Filtrez par theme, chefferie ou source pour decouvrir les lignees du departement du Nde.
            </p>

            {{-- Stats --}}
            <div class="flex flex-wrap gap-6 mt-6">
                <div class="text-center">
                    <span class="block text-2xl font-bold text-secondary">{{ number_format($counts['total']) }}</span>
                    <span class="text-xs text-white/50 uppercase tracking-wider">Ndab</span>
                </div>
                <div class="text-center">
                    <span class="block text-2xl font-bold text-white">{{ number_format($counts['terrain']) }}</span>
                    <span class="text-xs text-white/50 uppercase tracking-wider">Terrain</span>
                </div>
                <div class="text-center">
                    <span class="block text-2xl font-bold text-white">{{ number_format($counts['catalogue']) }}</span>
                    <span class="text-xs text-white/50 uppercase tracking-wider">Source secondaire</span>
                </div>
                <div class="text-center">
                    <span class="block text-2xl font-bold text-white">{{ $themes->count() }}</span>
                    <span class="text-xs text-white/50 uppercase tracking-wider">Themes</span>
                </div>
            </div>

            {{-- Barre de recherche --}}
            <div class="mt-8 max-w-2xl">
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <label for="explorer-search" class="sr-only">Rechercher un Ndab</label>
                    <input
                        type="search"
                        id="explorer-search"
                        x-model.debounce.400ms="searchQuery"
                        @input.debounce.400ms="resetAndFetch()"
                        placeholder="Rechercher par nom, traduction, composition..."
                        class="w-full pl-12 pr-4 py-4 bg-white/10 border border-white/20 rounded-2xl text-sm text-white placeholder-white/50 focus:outline-none focus:border-secondary/50 focus:ring-2 focus:ring-secondary/20 transition-colors"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Filtres --}}
    <section class="border-b border-outline-variant/20 bg-surface sticky top-16 z-30">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-4">
            <div class="flex flex-wrap items-center gap-3">
                {{-- Source tabs --}}
                <button @click="setFilter('source', null)" :class="!filters.source ? 'bg-gradient-cta text-on-primary shadow-sm shadow-primary/20' : 'bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high'" class="px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Tous
                </button>
                <button @click="setFilter('source', 'terrain')" :class="filters.source === 'terrain' ? 'bg-gradient-cta text-on-primary shadow-sm shadow-primary/20' : 'bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high'" class="px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Terrain
                </button>
                <button @click="setFilter('source', 'pdf_tableau2')" :class="filters.source === 'pdf_tableau2' ? 'bg-gradient-cta text-on-primary shadow-sm shadow-primary/20' : 'bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high'" class="px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    source secondaire
                </button>

                {{-- Separator --}}
                <div class="hidden sm:block w-px h-6 bg-outline-variant/30"></div>

                {{-- Type filters (terrain only) --}}
                <template x-if="filters.source === 'terrain'">
                    <div class="flex flex-wrap gap-2">
                        <button @click="setFilter('type', null)" :class="!filters.type ? 'bg-secondary-container text-on-surface' : 'bg-surface-container text-on-surface-variant hover:text-on-surface'" class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                            Tous types
                        </button>
                        <button @click="setFilter('type', 'commun')" :class="filters.type === 'commun' ? 'bg-secondary-container text-on-surface' : 'bg-surface-container text-on-surface-variant hover:text-on-surface'" class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                            Commun
                        </button>
                        <button @click="setFilter('type', 'specifique')" :class="filters.type === 'specifique' ? 'bg-secondary-container text-on-surface' : 'bg-surface-container text-on-surface-variant hover:text-on-surface'" class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                            Specifique
                        </button>
                        <button @click="setFilter('type', 'mekat')" :class="filters.type === 'mekat' ? 'bg-tertiary text-on-tertiary' : 'bg-surface-container text-on-surface-variant hover:text-on-surface'" class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                            Mekat
                        </button>
                    </div>
                </template>

                {{-- Separator --}}
                <div class="hidden sm:block w-px h-6 bg-outline-variant/30"></div>

                {{-- Dropdowns --}}
                <select x-model="filters.theme_id" @change="resetAndFetch()" class="px-3 py-2 rounded-xl text-sm bg-surface-container border-0 text-on-surface-variant focus:ring-2 focus:ring-primary/20 cursor-pointer">
                    <option value="">Tous les themes</option>
                    @foreach($themes as $theme)
                        <option value="{{ $theme->id }}">{{ $theme->nom }}</option>
                    @endforeach
                </select>

                <select x-model="filters.chefferie_id" @change="resetAndFetch()" class="px-3 py-2 rounded-xl text-sm bg-surface-container border-0 text-on-surface-variant focus:ring-2 focus:ring-primary/20 cursor-pointer">
                    <option value="">Toutes les chefferies</option>
                    @foreach($chefferies as $chefferie)
                        <option value="{{ $chefferie->id }}">{{ $chefferie->nom }}</option>
                    @endforeach
                </select>

                {{-- Active filter count --}}
                <template x-if="activeFilterCount > 0">
                    <button @click="clearFilters()" class="ml-auto text-xs text-primary hover:text-primary-light transition-colors flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        Effacer les filtres (<span x-text="activeFilterCount"></span>)
                    </button>
                </template>
            </div>
        </div>
    </section>

    {{-- Contenu --}}
    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
        {{-- Result count --}}
        <div class="flex items-center justify-between mb-6">
            <p class="text-sm text-on-surface-variant">
                <span x-text="meta.total"></span> resultat(s)
                <template x-if="meta.last_page > 1">
                    <span> &mdash; page <span x-text="meta.current_page"></span> / <span x-text="meta.last_page"></span></span>
                </template>
            </p>
        </div>

        {{-- Loading --}}
        <div x-show="loading" class="flex justify-center py-16">
            <div class="flex items-center gap-3 text-on-surface-variant">
                <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm">Chargement...</span>
            </div>
        </div>

        {{-- Cards grid --}}
        <div x-show="!loading" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="ndab in ndabs" :key="ndab.id">
                <article class="bg-surface border border-outline-variant/20 rounded-2xl p-6 card-elevated cursor-pointer group" @click="openDetail(ndab.id)" role="button" tabindex="0" @keydown.enter="openDetail(ndab.id)" @keydown.space.prevent="openDetail(ndab.id)">
                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded"
                            :class="{
                                'bg-primary/10 text-primary': ndab.source === 'terrain',
                                'bg-tertiary-container/30 text-tertiary': ndab.source === 'pdf_tableau2',
                                'bg-secondary/15 text-primary-dark': ndab.source === 'thematique'
                            }"
                            x-text="ndab.source === 'pdf_tableau2' ? 'Catalogue' : ndab.source === 'terrain' ? 'Terrain' : 'Thematique'">
                        </span>
                        <template x-if="ndab.type_ndab && ndab.type_ndab !== 'catalogue'">
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded bg-surface-container text-on-surface-variant" x-text="formatType(ndab.type_ndab)"></span>
                        </template>
                    </div>

                    {{-- Name --}}
                    <h3 class="font-display font-bold text-lg text-on-surface mb-1 group-hover:text-primary transition-colors" x-text="ndab.nom"></h3>

                    {{-- Medumba script (if different) --}}
                    <template x-if="ndab.nom_medumba && ndab.nom_medumba !== ndab.nom">
                        <p class="text-xs text-on-surface-variant/60 italic mb-2" x-text="ndab.nom_medumba"></p>
                    </template>

                    {{-- Description --}}
                    <p class="text-sm text-on-surface-variant leading-relaxed mb-3 line-clamp-2" x-text="ndab.traduction_fr || ndab.composition || ''"></p>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between">
                        <template x-if="ndab.chefferie">
                            <div class="flex items-center gap-1.5 text-xs text-on-surface-variant">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span x-text="ndab.chefferie"></span>
                            </div>
                        </template>
                        <template x-if="ndab.themes && ndab.themes.length > 0">
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded bg-secondary/15 text-primary-dark truncate max-w-32" x-text="ndab.themes[0]"></span>
                        </template>
                    </div>
                </article>
            </template>
        </div>

        {{-- Empty state --}}
        <div x-show="!loading && ndabs.length === 0" class="text-center py-16">
            <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-on-surface-variant/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <p class="text-on-surface-variant">Aucun Ndab ne correspond a votre recherche.</p>
            <p class="text-sm text-on-surface-variant/60 mt-2">Essayez avec d'autres termes ou <a href="{{ route('chat') }}" class="text-primary hover:underline">posez votre question a l'Agent Ndab</a>.</p>
        </div>

        {{-- Pagination --}}
        <div x-show="!loading && meta.last_page > 1" class="flex items-center justify-center gap-2 mt-10">
            <button @click="goToPage(meta.current_page - 1)" :disabled="meta.current_page <= 1" :class="meta.current_page <= 1 ? 'opacity-30 cursor-not-allowed' : 'hover:bg-surface-container-high'" class="p-2 rounded-xl bg-surface-container text-on-surface-variant transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </button>

            <template x-for="p in pageNumbers" :key="p">
                <button @click="typeof p === 'number' && goToPage(p)" :class="p === meta.current_page ? 'bg-gradient-cta text-on-primary shadow-sm' : typeof p === 'number' ? 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' : 'cursor-default bg-transparent text-on-surface-variant'" class="w-10 h-10 rounded-xl text-sm font-medium transition-colors" x-text="p">
                </button>
            </template>

            <button @click="goToPage(meta.current_page + 1)" :disabled="meta.current_page >= meta.last_page" :class="meta.current_page >= meta.last_page ? 'opacity-30 cursor-not-allowed' : 'hover:bg-surface-container-high'" class="p-2 rounded-xl bg-surface-container text-on-surface-variant transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </button>
        </div>

        {{-- Note --}}
       
    </section>

    {{-- Detail Modal --}}
    <div x-show="detailOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="detailOpen = false" role="dialog" aria-modal="true">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-primary-dark/60 backdrop-blur-sm" @click="detailOpen = false"></div>

        {{-- Panel --}}
        <div x-show="detailOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="relative bg-surface rounded-2xl shadow-2xl max-w-2xl w-full max-h-[85vh] overflow-y-auto">
            {{-- Close --}}
            <button @click="detailOpen = false" class="absolute top-4 right-4 p-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors z-10" aria-label="Fermer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>

            {{-- Loading detail --}}
            <div x-show="detailLoading" class="flex justify-center py-20">
                <svg class="animate-spin w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            {{-- Detail content --}}
            <template x-if="detail && !detailLoading">
                <div class="p-8">
                    {{-- Header --}}
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded"
                            :class="{
                                'bg-primary/10 text-primary': detail.source === 'terrain',
                                'bg-tertiary-container/30 text-tertiary': detail.source === 'pdf_tableau2',
                                'bg-secondary/15 text-primary-dark': detail.source === 'thematique'
                            }"
                            x-text="detail.source === 'pdf_tableau2' ? 'Catalogue PDF' : detail.source === 'terrain' ? 'Terrain' : 'Thematique'">
                        </span>
                        <template x-if="detail.type_ndab && detail.type_ndab !== 'catalogue'">
                            <span class="text-[10px] font-medium px-2.5 py-1 rounded bg-surface-container text-on-surface-variant" x-text="formatType(detail.type_ndab)"></span>
                        </template>
                        <template x-if="detail.numero_pdf">
                            <span class="text-[10px] font-medium px-2.5 py-1 rounded bg-surface-container text-on-surface-variant" x-text="'#' + detail.numero_pdf"></span>
                        </template>
                    </div>

                    {{-- Name --}}
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-on-surface mb-1" x-text="detail.nom"></h2>
                    <template x-if="detail.nom_medumba && detail.nom_medumba !== detail.nom">
                        <p class="text-sm text-on-surface-variant/60 italic mb-4" x-text="detail.nom_medumba + ' (ecriture medumba)'"></p>
                    </template>

                    {{-- Composition --}}
                    <template x-if="detail.composition">
                        <div class="mt-4 p-4 bg-surface-container rounded-xl">
                            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant/60 mb-1">Composition</p>
                            <p class="text-sm text-on-surface leading-relaxed" x-text="detail.composition"></p>
                        </div>
                    </template>

                    {{-- Translation --}}
                    <template x-if="detail.traduction_fr">
                        <div class="mt-4 p-4 bg-secondary/5 rounded-xl border border-secondary/10">
                            <p class="text-xs font-semibold uppercase tracking-wider text-primary-dark/70 mb-1">Traduction</p>
                            <p class="text-sm text-on-surface leading-relaxed" x-text="detail.traduction_fr"></p>
                        </div>
                    </template>

                    {{-- Chefferie --}}
                    <template x-if="detail.chefferie">
                        <div class="mt-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-on-surface-variant/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span class="text-sm text-on-surface-variant">Chefferie de <strong class="text-on-surface" x-text="detail.chefferie"></strong></span>
                        </div>
                    </template>

                    {{-- Themes --}}
                    <template x-if="detail.themes && detail.themes.length > 0">
                        <div class="mt-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant/60 mb-2">Themes</p>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="theme in detail.themes" :key="theme.id">
                                    <span class="text-xs font-medium px-3 py-1.5 rounded-lg bg-secondary/15 text-primary-dark" x-text="'Tableau ' + theme.numero_tableau + ' — ' + theme.nom"></span>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Familles --}}
                    <template x-if="detail.familles && detail.familles.length > 0">
                        <div class="mt-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant/60 mb-2">Familles</p>
                            <div class="space-y-2">
                                <template x-for="(fam, i) in detail.familles" :key="i">
                                    <div class="flex items-center gap-2 text-sm">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="fam.type_famille === 'interne' ? 'bg-primary' : 'bg-tertiary'"></span>
                                        <span class="text-on-surface" x-text="fam.nom_mveu"></span>
                                        <span class="text-on-surface-variant/60 text-xs" x-text="'(' + fam.type_famille + (fam.chefferie ? ' — ' + fam.chefferie : '') + ')'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Villages --}}
                    <template x-if="detail.villages && detail.villages.length > 0">
                        <div class="mt-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant/60 mb-2">Villages</p>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="v in detail.villages" :key="v">
                                    <span class="text-xs font-medium px-3 py-1.5 rounded-lg bg-surface-container text-on-surface-variant" x-text="v"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function explorerApp() {
    return {
        ndabs: [],
        meta: { total: 0, per_page: 24, current_page: 1, last_page: 1 },
        loading: false,
        searchQuery: '',
        filters: {
            source: null,
            type: null,
            theme_id: '',
            chefferie_id: '',
        },

        // Detail modal
        detailOpen: false,
        detailLoading: false,
        detail: null,

        get activeFilterCount() {
            let count = 0;
            if (this.searchQuery) count++;
            if (this.filters.source) count++;
            if (this.filters.type) count++;
            if (this.filters.theme_id) count++;
            if (this.filters.chefferie_id) count++;
            return count;
        },

        get pageNumbers() {
            const pages = [];
            const total = this.meta.last_page;
            const current = this.meta.current_page;

            if (total <= 7) {
                for (let i = 1; i <= total; i++) pages.push(i);
            } else {
                pages.push(1);
                if (current > 3) pages.push('...');
                for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
                    pages.push(i);
                }
                if (current < total - 2) pages.push('...');
                pages.push(total);
            }
            return pages;
        },

        setFilter(key, value) {
            this.filters[key] = value;
            if (key === 'source' && value !== 'terrain') {
                this.filters.type = null;
            }
            this.resetAndFetch();
        },

        clearFilters() {
            this.searchQuery = '';
            this.filters = { source: null, type: null, theme_id: '', chefferie_id: '' };
            this.resetAndFetch();
        },

        resetAndFetch() {
            this.meta.current_page = 1;
            this.fetchNdabs();
        },

        goToPage(page) {
            if (page < 1 || page > this.meta.last_page) return;
            this.meta.current_page = page;
            this.fetchNdabs();
            window.scrollTo({ top: 400, behavior: 'smooth' });
        },

        async fetchNdabs() {
            this.loading = true;
            try {
                const params = new URLSearchParams();
                params.set('page', this.meta.current_page);
                if (this.searchQuery) params.set('search', this.searchQuery);
                if (this.filters.source) params.set('source', this.filters.source);
                if (this.filters.type) params.set('type', this.filters.type);
                if (this.filters.theme_id) params.set('theme_id', this.filters.theme_id);
                if (this.filters.chefferie_id) params.set('chefferie_id', this.filters.chefferie_id);

                const response = await fetch(`{{ route('api.ndabs.search') }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (!response.ok) throw new Error('Erreur reseau');
                const data = await response.json();
                this.ndabs = data.data;
                this.meta = data.meta;
            } catch (e) {
                console.error('Erreur:', e);
            } finally {
                this.loading = false;
            }
        },

        async openDetail(id) {
            this.detailOpen = true;
            this.detailLoading = true;
            this.detail = null;
            try {
                const response = await fetch(`/api/ndabs/${id}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error('Erreur reseau');
                this.detail = await response.json();
            } catch (e) {
                console.error('Erreur:', e);
                this.detailOpen = false;
            } finally {
                this.detailLoading = false;
            }
        },

        formatType(type) {
            const labels = {
                'commun': 'Commun',
                'specifique': 'Specifique',
                'mekat_fils': 'Mekat fils',
                'mekat_fille': 'Mekat fille',
                'source secondaire': 'source secondaire'
            };
            return labels[type] || type;
        }
    };
}
</script>
@endpush
