@extends('layouts.app')

@section('title', 'Agent Ndab')
@section('description', 'Posez vos questions sur le patrimoine culturel Ndab. Notre agent IA repond avec precision grace au graphe de connaissances Medumba.')
@section('no-footer', true)

@push('head')
<style>
    /* Page chat : layout fixe plein ecran */
    html, body, main, #main-content { height: 100%; margin: 0; padding: 0; overflow: hidden; }
    body { min-height: 100% !important; }

    /* Animations d'entree en cascade */
    @keyframes chat-fade-up {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes chat-scale-in {
        from { opacity: 0; transform: scale(0.7); }
        to { opacity: 1; transform: scale(1); }
    }
    @keyframes chat-glow-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(var(--color-primary), 0); border-color: rgba(var(--color-outline-variant), 0.3); }
        50% { box-shadow: 0 0 16px 4px rgba(var(--color-primary), 0.12); border-color: rgba(var(--color-primary), 0.5); }
    }
    @keyframes chat-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
    @keyframes chat-typing-hint {
        0%, 60%, 100% { opacity: 0.5; }
        30% { opacity: 1; }
    }
    .chat-anim-icon { animation: chat-scale-in 0.5s ease-out both, chat-float 3s ease-in-out 1.5s infinite; }
    .chat-anim-title { opacity: 0; animation: chat-fade-up 0.5s ease-out 0.15s both; }
    .chat-anim-desc { opacity: 0; animation: chat-fade-up 0.5s ease-out 0.3s both; }
    .chat-anim-input { opacity: 0; animation: chat-fade-up 0.5s ease-out 0.45s both; }
    .chat-anim-input textarea { animation: chat-glow-pulse 2.5s ease-in-out 1.5s 3; }
    .chat-anim-suggestions { opacity: 0; animation: chat-fade-up 0.5s ease-out 0.6s both; }
    .chat-anim-hint { animation: chat-typing-hint 2s ease-in-out 2s infinite; }

    /* Defilement automatique des suggestions */
    @keyframes chat-scroll-left {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .chat-suggestions-track {
        display: flex;
        gap: 0.75rem;
        width: max-content;
        animation: chat-scroll-left 20s linear infinite;
    }
    .chat-suggestions-track:hover {
        animation-play-state: paused;
    }

    /* Boutons flottants animes */
    @keyframes chat-float-btn-1 {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
    @keyframes chat-float-btn-2 {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    .chat-float-btn-1 { animation: chat-float-btn-1 3s ease-in-out infinite; }
    .chat-float-btn-2 { animation: chat-float-btn-2 3.5s ease-in-out 0.5s infinite; }
</style>
@endpush

@section('content')

<div class="fixed inset-0 flex flex-col overflow-hidden" x-data="chatApp()">
    {{-- Navbar spacer (meme hauteur que la navbar fixed) --}}
    <div class="shrink-0 h-16 lg:h-20"></div>
    {{-- Conteneur principal : sidebar + chat, occupe tout l'espace restant --}}
    <div class="flex-1 flex flex-row min-h-0 w-full">

        {{-- Overlay mobile sidebar --}}
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/40 z-40 lg:hidden"></div>

        {{-- Sidebar : mobile = overlay fixed, desktop = statique dans le flex --}}
        <aside :style="sidebarOpen ? 'display:flex; position:fixed; top:0; bottom:0; left:0; z-index:50; width:260px; max-width:260px; padding-top:4rem; background:#fff; box-shadow:0 20px 25px -5px rgba(0,0,0,.1)' : 'width:220px; max-width:220px; min-width:220px'"
               class="hidden lg:flex flex-col shrink-0 min-h-0 border-r border-outline-variant/20 bg-surface overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div>
                    <h2 class="font-display font-bold text-lg text-on-surface mb-1 text-balance">Agent Ndab</h2>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        Patrimoine culturel Ndab, departement du Nde.
                    </p>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg hover:bg-surface-container transition-colors" aria-label="Fermer le menu">
                    <svg class="w-5 h-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-4 pb-3">
                <button @click="newConversation(); sidebarOpen = false" class="w-full flex items-center gap-2 px-3 py-2.5 bg-surface border border-outline-variant/30 rounded-xl text-sm font-medium text-on-surface hover:border-primary/50 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Nouvelle conversation
                </button>
            </div>

            {{-- Historique des conversations --}}
            <div class="px-4 flex-1 overflow-y-auto min-h-0" x-show="conversations.length > 0">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant/60 mb-2">Historique</h3>
                <div class="space-y-1">
                    <template x-for="conv in conversations" :key="conv.id">
                        <div class="relative group">
                            {{-- Mode edition du titre --}}
                            <template x-if="editingConvId === conv.id">
                                <form @submit.prevent="saveRename(conv)" class="flex items-center gap-1 px-2 py-1">
                                    <input
                                        type="text"
                                        x-model="editingConvTitle"
                                        x-ref="renameInput"
                                        @keydown.escape="editingConvId = null"
                                        class="flex-1 min-w-0 px-2 py-1 rounded-lg text-sm bg-surface border border-primary/40 text-on-surface focus:outline-none focus:ring-1 focus:ring-primary/30"
                                    >
                                    <button type="submit" class="shrink-0 w-6 h-6 rounded-md bg-primary/10 text-primary flex items-center justify-center hover:bg-primary/20" title="Enregistrer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                    <button type="button" @click="editingConvId = null" class="shrink-0 w-6 h-6 rounded-md text-on-surface-variant flex items-center justify-center hover:bg-surface-container" title="Annuler">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            </template>

                            {{-- Mode normal --}}
                            <template x-if="editingConvId !== conv.id">
                                <div class="flex items-center">
                                    <button
                                        @click="loadConversation(conv.id); sidebarOpen = false"
                                        :class="conversationId === conv.id ? 'bg-primary/10 text-primary border-primary/20' : 'text-on-surface-variant hover:bg-surface-container'"
                                        class="flex-1 min-w-0 text-left px-3 py-2 rounded-xl text-sm transition-colors leading-snug border border-transparent truncate"
                                        x-text="conv.title"
                                    ></button>
                                    {{-- Menu bouton --}}
                                    <div class="shrink-0 opacity-0 group-hover:opacity-100 transition-opacity relative" x-data="{ menuOpen: false }">
                                        <button @click.stop="menuOpen = !menuOpen" class="w-7 h-7 rounded-lg flex items-center justify-center text-on-surface-variant/50 hover:text-on-surface hover:bg-surface-container transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                        </button>
                                        {{-- Dropdown menu --}}
                                        <div x-show="menuOpen" @click.outside="menuOpen = false" x-transition
                                             class="absolute right-0 top-8 z-50 w-44 bg-surface border border-outline-variant/20 rounded-xl shadow-lg shadow-primary/5 py-1 text-sm">
                                            <button @click="startRename(conv); menuOpen = false" class="w-full text-left px-4 py-2 text-on-surface hover:bg-surface-container flex items-center gap-2">
                                                <svg class="w-4 h-4 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                Renommer
                                            </button>
                                            <button @click="shareConversation(conv.id); menuOpen = false" class="w-full text-left px-4 py-2 text-on-surface hover:bg-surface-container flex items-center gap-2">
                                                <svg class="w-4 h-4 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                                                Partager
                                            </button>
                                            <div class="border-t border-outline-variant/20 my-1"></div>
                                            <button @click="deleteConversation(conv.id); menuOpen = false" class="w-full text-left px-4 py-2 text-error hover:bg-error/5 flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                Supprimer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Suggestions (quand pas d'historique) --}}
            <div class="px-4 flex-1 overflow-y-auto min-h-0" x-show="conversations.length === 0">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant/60 mb-2">Suggestions</h3>
                <div class="space-y-1">
                    <button @click="sendSuggestion('De qui un enfant reçoit-il son Ndab de Mekat ?')" class="w-full text-left px-3 py-2.5 rounded-xl text-xs text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors leading-snug">
                        De qui un enfant reçoit-il son Ndab de Mekat ?
                    </button>
                    <button @click="sendSuggestion('Comment se transmet le Ndab aux garcons ?')" class="w-full text-left px-3 py-2.5 rounded-xl text-xs text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors leading-snug">
                        Comment se transmet le Ndab aux garcons ?
                    </button>
                    <button @click="sendSuggestion('Difference entre Ndab interne et integre ?')" class="w-full text-left px-3 py-2.5 rounded-xl text-xs text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors leading-snug">
                        Difference entre Ndab interne et integre ?
                    </button>
                </div>
            </div>

            {{-- Actions conversation --}}
            <div class="p-4 border-t border-outline-variant/20 shrink-0 space-y-1">
                <button
                    @click="exportPdf()"
                    :disabled="messages.length === 0"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors disabled:opacity-30 disabled:cursor-not-allowed"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Exporter en PDF
                </button>

                @auth
                {{-- Gestion de compte --}}
                <a href="{{ route('profile') }}" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="" class="w-5 h-5 rounded-md object-cover">
                    @else
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    @endif
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-on-surface-variant hover:text-error hover:bg-error/5 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Deconnexion
                    </button>
                </form>
                @endauth
            </div>
        </aside>

        {{-- Zone de chat --}}
        <div class="flex-1 flex flex-col min-h-0 min-w-0 relative">

            {{-- Boutons flottants animes (zone droite, actifs quand conversation active) --}}
            <div x-show="messages.length > 0" x-transition.opacity.duration.300ms class="absolute z-10 hidden lg:flex flex-col items-end" style="right:5%; top:40%">
                <button @click="exportPdf()" class="chat-float-btn-1 flex items-center gap-2 px-4 py-2.5 bg-surface border border-outline-variant/20 rounded-xl text-sm font-medium text-on-surface-variant hover:text-on-surface hover:border-primary/40 hover:shadow-lg transition-all shadow-sm" title="Exporter en PDF">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Exporter PDF
                </button>
                <button @click="shareConversation(conversationId)" class="chat-float-btn-2 flex items-center gap-2 px-4 py-2.5 bg-surface border border-outline-variant/20 rounded-xl text-sm font-medium text-on-surface-variant hover:text-on-surface hover:border-primary/40 hover:shadow-lg transition-all shadow-sm mt-6 mr-8" title="Partager la conversation">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8M16 6l-4-4-4 4M12 2v13"/></svg>
                    Partager
                </button>
            </div>

            {{-- Barre mobile : hamburger + titre --}}
            <div class="lg:hidden shrink-0 flex items-center gap-3 px-4 py-2.5 border-b border-outline-variant/20 bg-surface/80 backdrop-blur-sm">
                <button @click="sidebarOpen = true" class="p-1.5 rounded-lg hover:bg-surface-container transition-colors" aria-label="Ouvrir le menu">
                    <svg class="w-5 h-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="text-sm font-semibold text-on-surface truncate">Agent Ndab</span>
                <button @click="newConversation()" class="ml-auto p-1.5 rounded-lg hover:bg-surface-container transition-colors" aria-label="Nouvelle conversation">
                    <svg class="w-5 h-5 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>

            {{-- Etat vide / Welcome + Input --}}
            <div x-show="messages.length === 0" class="flex-1 flex flex-col justify-center px-6" style="padding-left:10%; padding-bottom:12%">
                <div class="max-w-2xl w-full text-center">
                    <div class="chat-anim-icon w-20 h-20 rounded-3xl bg-primary/10 flex items-center justify-center mb-6 mx-auto ring-1 ring-primary/10">
                        <svg class="w-10 h-10 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h2 class="chat-anim-title font-display text-3xl font-bold text-on-surface mb-3 text-balance">Bienvenue sur l'Agent Ndab</h2>
                    <p class="chat-anim-desc text-on-surface-variant text-base leading-relaxed mb-8">
                        Posez-moi vos questions sur le patrimoine culturel Ndab, les noms de gratitude, les lignees et les traditions du departement du Nde.
                    </p>

                    {{-- Input centre avec animation d'attraction --}}
                    <form @submit.prevent="sendMessage()" class="chat-anim-input mb-8">
                        <div class="flex items-end gap-3">
                            <div class="flex-1 relative">
                                <label for="chat-input-empty" class="sr-only">Votre question sur le Ndab</label>
                                <textarea
                                    id="chat-input-empty"
                                    x-model="userInput"
                                    @keydown.enter.prevent="if (!$event.shiftKey) sendMessage()"
                                    placeholder="Ex : C'est quoi un Ndab ?"
                                    rows="2"
                                    class="w-full px-6 py-4 bg-surface-container border border-outline-variant/30 rounded-2xl text-base text-on-surface placeholder-on-surface-variant/50 resize-none focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                                    style="min-height: 64px; max-height: 150px;"
                                    x-ref="inputEmpty"
                                ></textarea>
                            </div>
                            <button
                                type="submit"
                                :disabled="!userInput.trim() || isLoading"
                                class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-cta text-on-primary flex items-center justify-center hover:opacity-90 transition-opacity shadow-md shadow-primary/20 disabled:opacity-40 disabled:cursor-not-allowed disabled:shadow-none"
                                aria-label="Envoyer le message"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-7 7m7-7l7 7" />
                                </svg>
                            </button>
                        </div>
                        <p class="chat-anim-hint text-xs text-on-surface-variant/50 mt-3 text-center">
                            Tapez votre question ou cliquez sur une suggestion ci-dessous
                        </p>
                    </form>

                    {{-- Quick suggestions : defilement anime automatique --}}
                    <div class="chat-anim-suggestions overflow-hidden" style="-webkit-mask-image:linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%); mask-image:linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%)">
                        <div class="chat-suggestions-track">
                            <button @click="sendSuggestion('De qui un enfant reçoit-il son Ndab de Mekat ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap">
                                De qui un enfant reçoit-il son Ndab de Mekat ?
                            </button>
                            <button @click="sendSuggestion('Comment se transmet le Ndab ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap">
                                Transmission du Ndab ?
                            </button>
                            <button @click="sendSuggestion('Difference entre Ndab interne et integre ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap">
                                Ndab interne vs integre ?
                            </button>
                            <button @click="sendSuggestion('D ou vient le Ndab ngon la d une fille ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap">
                                D'ou vient le Ndab ngon la' d'une fille ?
                            </button>
                            {{-- Doublon pour boucle fluide --}}
                            <button @click="sendSuggestion('De qui un enfant reçoit-il son Ndab de Mekat ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap" aria-hidden="true">
                                De qui un enfant reçoit-il son Ndab de Mekat ?
                            </button>
                            <button @click="sendSuggestion('Comment se transmet le Ndab ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap" aria-hidden="true">
                                Transmission du Ndab ?
                            </button>
                            <button @click="sendSuggestion('Difference entre Ndab interne et integre ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap" aria-hidden="true">
                                Ndab interne vs integre ?
                            </button>
                            <button @click="sendSuggestion('D ou vient le Ndab ngon la d une fille ?')" class="shrink-0 px-4 py-3 bg-surface-container rounded-xl text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors border border-outline-variant/20 whitespace-nowrap" aria-hidden="true">
                                D'ou vient le Ndab ngon la' d'une fille ?
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Conversation active : messages scrollables + input fixe en bas --}}
            <template x-if="messages.length > 0">
                <div class="flex-1 flex flex-col min-h-0">
                    {{-- Zone scrollable des messages --}}
                    <div class="flex-1 overflow-y-auto px-4 lg:px-8 py-6" id="chat-messages" x-ref="messages">
                        <div class="max-w-3xl mx-auto space-y-6">
                            <template x-for="(msg, index) in messages" :key="index">
                                <div>
                                    {{-- Message utilisateur --}}
                                    <div x-show="msg.role === 'user'" class="flex justify-end group">
                                        <div class="flex items-start gap-2">
                                            {{-- Boutons copier / modifier --}}
                                            <div class="flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-opacity mt-1">
                                                <button
                                                    @click="copyMessage(msg.content)"
                                                    class="w-7 h-7 rounded-lg bg-surface-container border border-outline-variant/20 flex items-center justify-center text-on-surface-variant hover:text-primary hover:border-primary/30 transition-colors"
                                                    title="Copier"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                                                </button>
                                                <button
                                                    @click="editMessage(index)"
                                                    class="w-7 h-7 rounded-lg bg-surface-container border border-outline-variant/20 flex items-center justify-center text-on-surface-variant hover:text-primary hover:border-primary/30 transition-colors"
                                                    title="Modifier et renvoyer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                </button>
                                            </div>
                                            <div class="bg-primary text-on-primary px-6 py-3 rounded-2xl rounded-br-sm max-w-[85%] lg:max-w-[70%]">
                                                <p class="text-sm leading-relaxed" x-text="msg.content"></p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Message quota depasse --}}
                                    <div x-show="msg.isQuotaError" class="flex justify-center">
                                        <div class="max-w-[90%] lg:max-w-[70%] bg-amber-50 border border-amber-300 rounded-2xl px-5 py-4 flex flex-col items-center gap-3 text-center">
                                            <div class="flex items-start gap-3">
                                                <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <p class="text-sm text-amber-800 leading-relaxed" x-text="msg.content"></p>
                                            </div>
                                            <div x-show="msg.isGuest" class="flex items-center gap-2">
                                                <a href="/login" class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary text-sm font-medium rounded-xl hover:opacity-90 transition-opacity">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                                    Se connecter
                                                </a>
                                                <a href="/register" class="inline-flex items-center gap-1.5 px-4 py-2 bg-surface border border-primary/30 text-primary text-sm font-medium rounded-xl hover:bg-primary/5 transition-colors">
                                                    Creer un compte
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Avertissement quota (approche de la limite) --}}
                                    <div x-show="msg.isQuotaWarning" class="flex justify-center">
                                        <div class="max-w-[90%] lg:max-w-[70%] bg-blue-50 border border-blue-200 rounded-2xl px-4 py-3 text-center">
                                            <div class="flex items-center gap-2.5 mb-2">
                                                <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <p class="text-xs text-blue-700 leading-relaxed" x-text="msg.content"></p>
                                            </div>
                                            <div class="w-full rounded-full h-3 overflow-hidden" style="background-color: #e5e7eb;">
                                                <div class="h-full rounded-full transition-all duration-500"
                                                     :style="'width: ' + msg.quotaPct + '%; background-color: ' + (msg.quotaPct >= 83 ? '#dc2626' : msg.quotaPct >= 67 ? '#f59e0b' : '#2563eb')"></div>
                                            </div>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-[10px] text-gray-500" x-text="msg.quotaUsed + '/' + msg.quotaMax + ' utilisees'"></span>
                                                <span class="text-[10px] font-bold"
                                                      :style="'color: ' + (msg.quotaPct >= 83 ? '#dc2626' : msg.quotaPct >= 67 ? '#d97706' : '#2563eb')"
                                                      x-text="msg.quotaPct + '%'"></span>
                                                <a x-show="msg.isGuest" href="/register" class="text-[10px] font-semibold text-primary hover:underline">S'inscrire</a>
                                                <span x-show="!msg.isGuest" class="text-[10px] text-gray-500" x-text="msg.quotaRemaining + ' restante' + (msg.quotaRemaining > 1 ? 's' : '')"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Message agent --}}
                                    <div x-show="msg.role === 'assistant' && !msg.isQuotaError && !msg.isQuotaWarning" class="flex justify-start gap-2">
                                        <div class="shrink-0 w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center mt-1">
                                            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                        </div>
                                        <div class="max-w-[85%] lg:max-w-[70%]">
                                            <div class="bg-surface-container px-6 py-3 rounded-2xl rounded-bl-sm border border-outline-variant/20">
                                                <p class="text-sm leading-relaxed text-on-surface whitespace-pre-line" x-text="msg.content"></p>
                                            </div>
                                            {{-- Sources et metadata --}}
                                            <div x-show="msg.sources && msg.sources.length > 0" class="flex flex-wrap gap-1.5 mt-2 px-1">
                                                <template x-for="source in (msg.sources || [])" :key="source">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium"
                                                          :class="source.startsWith('[KG:') ? 'bg-primary/10 text-primary' : 'bg-tertiary/10 text-tertiary'"
                                                          x-text="source"></span>
                                                </template>
                                            </div>
                                            {{-- Boutons appreciation + copier --}}
                                            <div class="flex items-center gap-1 mt-2 px-1">
                                                <button
                                                    @click="copyMessage(msg.content)"
                                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-on-surface-variant/50 hover:text-primary hover:bg-primary/5 transition-colors"
                                                    title="Copier la reponse"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                                                </button>
                                                <button
                                                    @click="rateMessage(index, 1)"
                                                    :class="msg.userRating === 1 ? 'text-tertiary bg-tertiary/10' : 'text-on-surface-variant/50 hover:text-tertiary hover:bg-tertiary/5'"
                                                    class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                                                    title="Bonne reponse"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3H14z"/><path d="M7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/></svg>
                                                </button>
                                                <button
                                                    @click="rateMessage(index, -1)"
                                                    :class="msg.userRating === -1 ? 'text-error bg-error/10' : 'text-on-surface-variant/50 hover:text-error hover:bg-error/5'"
                                                    class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                                                    title="Reponse a ameliorer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M10 15v4a3 3 0 003 3l4-9V2H5.72a2 2 0 00-2 1.7l-1.38 9a2 2 0 002 2.3H10z"/><path d="M17 2h2.67A2.31 2.31 0 0122 4v7a2.31 2.31 0 01-2.33 2H17"/></svg>
                                                </button>
                                                <div x-show="msg.intention" class="ml-auto">
                                                    <span class="text-[10px] text-on-surface-variant/50" x-text="msg.intention ? msg.mode + ' / ' + msg.intention : ''"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{-- Typing indicator --}}
                            <div x-show="isLoading" class="flex justify-start gap-2">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center mt-1">
                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <div class="bg-surface-container px-6 py-4 rounded-2xl rounded-bl-sm border border-outline-variant/20">
                                    <div class="flex gap-1">
                                        <span class="w-2 h-2 rounded-full bg-on-surface-variant/40 animate-bounce" style="animation-delay: 0ms"></span>
                                        <span class="w-2 h-2 rounded-full bg-on-surface-variant/40 animate-bounce" style="animation-delay: 150ms"></span>
                                        <span class="w-2 h-2 rounded-full bg-on-surface-variant/40 animate-bounce" style="animation-delay: 300ms"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Input fixe en bas --}}
                    <div class="border-t border-outline-variant/20 bg-surface p-4 lg:px-8">
                        <form @submit.prevent="sendMessage()" class="max-w-3xl mx-auto">
                            <div class="flex items-end gap-2">
                                <div class="flex-1 relative">
                                    <label for="chat-input" class="sr-only">Votre question sur le Ndab</label>
                                    <textarea
                                        id="chat-input"
                                        x-model="userInput"
                                        @keydown.enter.prevent="if (!$event.shiftKey) sendMessage()"
                                        placeholder="Posez votre question sur le Ndab..."
                                        rows="1"
                                        class="w-full px-6 py-3 bg-surface-container border border-outline-variant/30 rounded-2xl text-sm text-on-surface placeholder-on-surface-variant/50 resize-none focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-colors"
                                        style="min-height: 48px; max-height: 120px;"
                                        x-ref="input"
                                    ></textarea>
                                </div>
                                <button
                                    type="submit"
                                    :disabled="!userInput.trim() || isLoading"
                                    class="flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-cta text-on-primary flex items-center justify-center hover:opacity-90 transition-opacity shadow-md shadow-primary/20 disabled:opacity-40 disabled:cursor-not-allowed disabled:shadow-none"
                                    aria-label="Envoyer le message"
                                >
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-7 7m7-7l7 7" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-on-surface-variant/50 mt-2 text-center">
                                L'Agent Ndab utilise la technologie KG-RAG.
                            </p>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function chatApp() {
    return {
        messages: [],
        conversations: [],
        userInput: '',
        isLoading: false,
        conversationId: null,
        copiedIndex: null,
        editingConvId: null,
        editingConvTitle: '',
        sidebarOpen: false,

        init() {
            this.loadConversations();
        },

        async sendMessage() {
            const content = this.userInput.trim();
            if (!content || this.isLoading) return;

            this.messages.push({ role: 'user', content, id: null });
            this.userInput = '';
            this.isLoading = true;
            this.scrollToBottom();

            try {
                const response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        message: content,
                        conversation_id: this.conversationId,
                    })
                });

                const data = await response.json();

                // Quota depasse (429)
                if (response.status === 429) {
                    const retryAfter = data.retry_after || 60;
                    this.messages.push({
                        role: 'assistant',
                        content: data.message || `Vous avez atteint la limite de questions par minute. Reessayez dans ${retryAfter} secondes.`,
                        sources: [],
                        id: null,
                        userRating: null,
                        isQuotaError: true,
                        isGuest: data.is_guest || false,
                    });
                    this.isLoading = false;
                    this.scrollToBottom();
                    return;
                }

                if (data.conversation_id) {
                    this.conversationId = data.conversation_id;
                }

                this.messages.push({
                    role: 'assistant',
                    content: data.response || 'Desole, je n\'ai pas pu trouver de reponse.',
                    sources: data.sources || [],
                    intention: data.intention || null,
                    mode: data.mode || null,
                    id: data.message_id || null,
                    userRating: null,
                });

                // Avertissement quota (des 50% d'utilisation)
                if (data.quota) {
                    const q = data.quota;
                    const threshold = Math.ceil(q.max / 2);
                    const used = q.max - q.remaining;
                    const pct = Math.round((used / q.max) * 100);
                    if (q.remaining <= threshold && q.remaining > 0) {
                        let warning = `Vous avez utilise ${pct}% de votre quota (${q.remaining} question${q.remaining > 1 ? 's' : ''} restante${q.remaining > 1 ? 's' : ''}).`;
                        if (q.is_guest) {
                            warning += ' Connectez-vous pour obtenir un quota elargi !';
                        }
                        this.messages.push({
                            role: 'assistant',
                            content: warning,
                            sources: [],
                            id: null,
                            userRating: null,
                            isQuotaWarning: true,
                            isGuest: q.is_guest,
                            quotaPct: pct,
                            quotaUsed: used,
                            quotaMax: q.max,
                            quotaRemaining: q.remaining,
                        });
                    }
                }

                this.loadConversations();
            } catch (error) {
                this.messages.push({
                    role: 'assistant',
                    content: 'Desole, une erreur est survenue. Veuillez reessayer.',
                    sources: [],
                    id: null,
                    userRating: null,
                });
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
            }
        },

        sendSuggestion(text) {
            this.userInput = text;
            this.sendMessage();
        },

        copyMessage(content) {
            navigator.clipboard.writeText(content).then(() => {});
        },

        exportPdf() {
            if (this.messages.length === 0) return;

            const conv = this.conversations.find(c => c.id === this.conversationId);
            const title = conv?.title || 'Conversation Ndab';
            const fileName = title.replace(/[^a-zA-Z0-9\u00C0-\u024F\s-]/g, '').trim();

            // Collecter toutes les sources
            const allSources = [];
            this.messages.forEach(msg => {
                if (msg.sources) {
                    msg.sources.forEach(s => { if (!allSources.includes(s)) allSources.push(s); });
                }
            });

            // Generer le PDF directement via jsPDF
            const loadScript = (url) => {
                if (url.includes('jspdf') && window.jspdf) return Promise.resolve();
                if (url.includes('html2canvas') && window.html2canvas) return Promise.resolve();
                return new Promise((resolve, reject) => {
                    const s = document.createElement('script');
                    s.src = url;
                    s.onload = resolve;
                    s.onerror = reject;
                    document.head.appendChild(s);
                });
            };

            Promise.all([
                loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.2/jspdf.umd.min.js'),
            ]).then(() => {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait' });
                const pageW = doc.internal.pageSize.getWidth();
                const margin = 15;
                const usable = pageW - margin * 2;
                let y = 20;

                const checkPage = (need) => {
                    if (y + need > doc.internal.pageSize.getHeight() - 15) {
                        doc.addPage();
                        y = 20;
                    }
                };

                // En-tete
                doc.setFontSize(20);
                doc.setTextColor(0, 51, 102);
                doc.text('AGENT YOBAKOKO', pageW / 2, y, { align: 'center' });
                y += 8;
                doc.setFontSize(10);
                doc.setTextColor(102, 102, 102);
                doc.text('Patrimoine Culturel Ndab \u2014 Departement du Nde', pageW / 2, y, { align: 'center' });
                y += 5;
                doc.setFontSize(9);
                doc.setTextColor(153, 153, 153);
                doc.text(new Date().toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }), pageW / 2, y, { align: 'center' });
                y += 12;

                // Echanges
                let currentQ = null;
                this.messages.forEach(msg => {
                    if (msg.isQuotaError || msg.isQuotaWarning) return;
                    if (msg.role === 'user') {
                        currentQ = msg.content;
                    } else if (msg.role === 'assistant' && currentQ) {
                        // Question
                        doc.setFontSize(11);
                        doc.setFont(undefined, 'bold');
                        doc.setTextColor(0, 51, 102);
                        const qLines = doc.splitTextToSize('Q : ' + currentQ, usable - 10);
                        checkPage(qLines.length * 5 + 10);
                        doc.setFillColor(240, 244, 248);
                        doc.rect(margin, y - 3, usable, qLines.length * 5 + 6, 'F');
                        doc.setFillColor(0, 51, 102);
                        doc.rect(margin, y - 3, 1.5, qLines.length * 5 + 6, 'F');
                        doc.text(qLines, margin + 5, y + 2);
                        y += qLines.length * 5 + 8;

                        // Reponse
                        doc.setFont(undefined, 'normal');
                        doc.setTextColor(45, 45, 45);
                        doc.setFontSize(10);
                        const aLines = doc.splitTextToSize(msg.content, usable - 6);
                        aLines.forEach(line => {
                            checkPage(6);
                            doc.text(line, margin + 4, y);
                            y += 5;
                        });
                        y += 8;
                        currentQ = null;
                    }
                });

                // Sources
                if (allSources.length > 0) {
                    checkPage(20);
                    y += 4;
                    doc.setFontSize(13);
                    doc.setFont(undefined, 'bold');
                    doc.setTextColor(0, 51, 102);
                    doc.text('Sources utilisees', margin, y);
                    y += 7;
                    doc.setFontSize(8);
                    doc.setFont(undefined, 'normal');
                    doc.setTextColor(26, 26, 26);
                    allSources.forEach(s => {
                        const sLines = doc.splitTextToSize(s, usable);
                        sLines.forEach(line => {
                            checkPage(5);
                            doc.text(line, margin + 2, y);
                            y += 4;
                        });
                        y += 1;
                    });
                }

                // Pied de page
                checkPage(15);
                y += 8;
                doc.setFontSize(8);
                doc.setTextColor(170, 170, 170);
                doc.text('Genere par Agent YOBAKOKO \u2014 yobakoko.com', pageW / 2, y, { align: 'center' });

                doc.save(fileName + '.pdf');
            }).catch(() => {
                alert('Erreur lors du chargement du generateur PDF.');
            });
        },

        _escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },

        editMessage(index) {
            const msg = this.messages[index];
            if (msg.role !== 'user') return;

            // Mettre le contenu dans l'input et supprimer les messages a partir de celui-ci
            this.userInput = msg.content;
            this.messages = this.messages.slice(0, index);

            // Focus sur l'input
            this.$nextTick(() => {
                const input = this.$refs.input || this.$refs.inputEmpty;
                if (input) input.focus();
            });
        },

        async rateMessage(index, rating) {
            const msg = this.messages[index];
            if (!msg.id) return;

            // Toggle : si meme note, on annule
            const newRating = msg.userRating === rating ? 0 : rating;
            msg.userRating = newRating === 0 ? null : newRating;

            try {
                await fetch(`/api/chat/messages/${msg.id}/feedback`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ rating: newRating }),
                });
            } catch (e) {
                // Revert on error
                msg.userRating = null;
            }
        },

        startRename(conv) {
            this.editingConvId = conv.id;
            this.editingConvTitle = conv.title;
            this.$nextTick(() => {
                const input = this.$el.querySelector('[x-ref="renameInput"]');
                if (input) { input.focus(); input.select(); }
            });
        },

        async saveRename(conv) {
            const title = this.editingConvTitle.trim();
            if (!title) return;
            try {
                await fetch(`/api/chat/conversations/${conv.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ title }),
                });
                conv.title = title;
            } catch (e) {}
            this.editingConvId = null;
        },

        async deleteConversation(id) {
            if (!confirm('Supprimer cette conversation et tous ses messages ?')) return;
            try {
                await fetch(`/api/chat/conversations/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                });
                this.conversations = this.conversations.filter(c => c.id !== id);
                if (this.conversationId === id) {
                    this.conversationId = null;
                    this.messages = [];
                }
            } catch (e) {}
        },

        async shareConversation(id) {
            try {
                const response = await fetch(`/api/chat/conversations/${id}/share`, {
                    headers: { 'Accept': 'application/json' },
                });
                const data = await response.json();
                if (data.text) {
                    if (navigator.share) {
                        await navigator.share({ title: data.title, text: data.text });
                    } else {
                        await navigator.clipboard.writeText(data.text);
                        alert('Conversation copiee dans le presse-papier !');
                    }
                }
            } catch (e) {}
        },

        newConversation() {
            this.messages = [];
            this.conversationId = null;
        },

        async loadConversations() {
            try {
                const response = await fetch('/api/chat/conversations?_t=' + Date.now(), {
                    headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' },
                });
                const data = await response.json();
                this.conversations = data.conversations || [];
            } catch (e) {
                // Silently fail for anonymous users
            }
        },

        async loadConversation(id) {
            try {
                const response = await fetch(`/api/chat/conversations/${id}/messages`, {
                    headers: { 'Accept': 'application/json' },
                });
                const data = await response.json();

                this.conversationId = id;
                this.messages = (data.messages || []).map(msg => ({
                    role: msg.role,
                    content: msg.content,
                    sources: msg.metadata?.sources || [],
                    intention: msg.metadata?.intention || null,
                    mode: msg.metadata?.mode || null,
                    id: msg.id || null,
                    userRating: msg.user_rating || null,
                }));
                this.scrollToBottom();
            } catch (e) {
                // Silently fail
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messages;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        }
    };
}
</script>
@endpush
