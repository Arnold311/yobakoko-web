@extends('layouts.app')

@section('title', 'YOBAKOKO')
@section('description', 'Explorez et preservez le patrimoine culturel Ndab du departement du Nde. Decouvrez les noms de gratitude, les lignees et les traditions Medumba via notre agent conversationnel.')

@section('content')

{{-- HERO SECTION --}}
<section class="relative min-h-screen flex items-center pt-20 overflow-hidden" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)">
    {{-- Background image --}}
    <div class="absolute inset-0">
        <img src="{{ asset('image/CHAT-IA.png') }}" alt="" class="w-full h-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 bg-white/85"></div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-surface-container to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 lg:px-8 w-full">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            {{-- Texte --}}
            <div class="max-w-xl">
                <div class="reveal" :class="shown && 'fade-in-up stagger-1'">
                    <div class="inline-flex items-center gap-2.5 px-5 py-2 bg-primary text-white text-xs font-bold tracking-wider uppercase mb-6">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Patrimoine Culturel Immateriels
                    </div>
                </div>

                <div class="reveal" :class="shown && 'fade-in-up stagger-2'">
                    <h1 class="font-sans font-bold tracking-tight  leading-tight  text-3xl sm:text-4xl lg:text-5xl text-on-surface text-balance">
                        Découvrez votre
                        <span class="text-gradient-primary">Ndab</span>,
                        <br>préservez votre identité.
                    </h1>
                </div>

                <div class="reveal" :class="shown && 'fade-in-up stagger-3'">
                    <p class="text-lg text-on-surface-variant leading-relaxed mb-8 max-w-md">
                        Le Ndab est un systeme de noms de gratitude qui encode l'identite lignagere, l'histoire des villages et les liens de parente chez les peuples Medumba du Nde.
                    </p>
                </div>

                <div class="reveal" :class="shown && 'fade-in-up stagger-4'">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('chat') }}" class="btn-arrow px-8 py-4 bg-gradient-cta text-on-primary rounded-2xl shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 text-base pulse-glow">
                            Interroger l'Agent Ndab
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('explorer') }}" class="btn-arrow px-8 py-4 border-2 border-outline-variant text-on-surface rounded-2xl hover:border-primary hover:text-primary text-base">
                            Explorer les Ndab
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Stats rapides avec compteurs animes --}}
                <div class="reveal" :class="shown && 'fade-in-up stagger-5'">
                    <div class="flex gap-8 mt-12 pt-8 border-t border-outline-variant/30"
                         x-data="counterStats()"
                         x-intersect.once="startCounting()">
                        <div class="relative">
                            <span class="font-sans text-3xl font-bold text-primary" x-text="count1 + '+'">0+</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Ndab recenses</span>
                            <div class="absolute -bottom-2 left-0 w-8 h-0.5 rounded-full bg-primary"></div>
                        </div>
                        <div class="relative">
                            <span class="font-sans text-3xl font-bold text-secondary" x-text="count2 + '+'">0+</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Villages documentes</span>
                            <div class="absolute -bottom-2 left-0 w-8 h-0.5 rounded-full bg-secondary"></div>
                        </div>
                        <div class="relative">
                            <span class="font-sans text-3xl font-bold text-primary-dark" x-text="count3">0</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Niveaux de Ndab</span>
                            <div class="absolute -bottom-2 left-0 w-8 h-0.5 rounded-full bg-primary-dark"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Illustration / Chat preview --}}
            <div class="hidden lg:block">
                <div class="relative reveal" :class="shown && 'fade-in-right stagger-3'">
                    {{-- Chat preview card --}}
                    <div class="bg-surface-container rounded-3xl p-6 shadow-2xl shadow-primary/10 border border-outline-variant/20 ring-1 ring-primary/5"
                         x-data="chatPreview()" x-init="startAnimation()">
                        <div class="flex items-center gap-2 mb-6 pb-4 border-b border-outline-variant/20">
                            <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
                                <svg class="w-5 h-5 text-on-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <span class="font-semibold text-sm text-on-surface">Agent Ndab</span>
                                <span class="block text-xs text-secondary">En ligne</span>
                            </div>
                        </div>

                        <div class="space-y-4">
                            {{-- Message utilisateur --}}
                            <div class="flex justify-end" x-show="step >= 1" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                                <div class="bg-primary text-on-primary px-4 py-3 rounded-2xl rounded-br-sm max-w-[280px] text-sm">
                                    Combien de Ndab reçoit un garçon à sa naissance ? Et une fille ? 
                                </div>
                            </div>

                            {{-- Typing indicator --}}
                            <div class="flex justify-start" x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                                <div class="bg-surface px-4 py-3 rounded-2xl rounded-bl-sm border border-outline-variant/20">
                                    <div class="flex gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-on-surface-variant/40 typing-dot"></span>
                                        <span class="w-2 h-2 rounded-full bg-on-surface-variant/40 typing-dot"></span>
                                        <span class="w-2 h-2 rounded-full bg-on-surface-variant/40 typing-dot"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Reponse agent --}}
                            <div class="flex justify-start" x-show="step >= 3" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                                <div class="bg-surface px-4 py-3 rounded-2xl rounded-bl-sm max-w-[320px] text-sm text-on-surface leading-relaxed border border-outline-variant/20">
                                   <strong class="text-primary"> Un garçon :</strong>  un seul, le Ndab de Mekat. <strong class="text-primary">Une fille :</strong>  deux, un Ndab de Mekat et un Ndab ngon là'.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Decorative elements --}}
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-secondary-container/20 rounded-full blur-2xl animate-float"></div>
                    <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-tertiary/10 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES SECTION --}}
<section class="py-28 lg:py-32 bg-surface-container" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="max-w-2xl mx-auto mb-16 lg:mb-20 text-center">
            <div class="reveal" :class="shown && 'fade-in-up'">
                <span class="inline-flex items-center gap-2 px-5 py-2 bg-primary text-white text-xs font-bold tracking-wider uppercase mb-4">Fonctionnalites</span>
            </div>
            <div class="reveal" :class="shown && 'fade-in-up stagger-1'">
                <h2 class="font-sans font-bold tracking-tight  leading-tight  text-3xl sm:text-4xl lg:text-5xl text-on-surface text-balance">
                    Un patrimoine vivant a portee de main
                </h2>
            </div>
            <div class="reveal" :class="shown && 'fade-in-up stagger-2'">
                <p class="text-on-surface-variant leading-relaxed text-lg">
                    YOBAKOKO met la richesse culturelle Ndab au coeur d'une experience numerique moderne, accessible a tous.
                </p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Feature 1 : Agent conversationnel --}}
            <div class="reveal bg-surface rounded-2xl p-8 border border-outline-variant/20 card-elevated group" :class="shown && 'fade-in-up stagger-1'">
                <div class="w-12 h-12 rounded-xl border border-primary/20 flex items-center justify-center mb-5 group-hover:bg-primary/5 transition-colors">
                    <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-lg text-on-surface mb-2">Agent Conversationnel</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Posez vos questions en langage naturel. L'agent IA, alimente par un graphe de connaissances, vous repond avec precision sur les Ndab, les lignees et les traditions.
                </p>
            </div>

            {{-- Feature 2 : Exploration --}}
            <div class="reveal bg-surface rounded-2xl p-8 border border-outline-variant/20 card-elevated group" :class="shown && 'fade-in-up stagger-2'">
                <div class="w-12 h-12 rounded-xl border border-secondary/20 flex items-center justify-center mb-5 group-hover:bg-secondary/5 transition-colors">
                    <svg class="w-6 h-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-lg text-on-surface mb-2">Exploration Libre</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Parcourez le catalogue des Ndab par village, par type (interne, integre) ou par niveau (commun, specifique, Mekat). Decouvrez les liens entre les lignees.
                </p>
            </div>

            {{-- Feature 3 : Transmission --}}
            <div class="reveal bg-surface rounded-2xl p-8 border border-outline-variant/20 card-elevated group" :class="shown && 'fade-in-up stagger-3'">
                <div class="w-12 h-12 rounded-xl border border-secondary/20 flex items-center justify-center mb-5 group-hover:bg-secondary/5 transition-colors">
                    <svg class="w-6 h-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-lg text-on-surface mb-2">Regles de Transmission</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Comprenez les regles precises : les garcons recoivent le Ndab de la mere, les filles des deux parents. Un systeme complexe encode dans chaque nom.
                </p>
            </div>

            {{-- Feature 4 : Graphe de connaissances --}}
            <div class="reveal bg-surface rounded-2xl p-8 border border-outline-variant/20 card-elevated group" :class="shown && 'fade-in-up stagger-4'">
                <div class="w-12 h-12 rounded-xl border border-primary/20 flex items-center justify-center mb-5 group-hover:bg-primary/5 transition-colors">
                    <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-lg text-on-surface mb-2">Graphe de Connaissances</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Un Knowledge Graph structure relie villages, lignees, Ndab et traditions. La technologie KG-RAG garantit des reponses fiables et contextuelles.
                </p>
            </div>

            {{-- Feature 5 : Preservation --}}
            <div class="reveal bg-surface rounded-2xl p-8 border border-outline-variant/20 card-elevated group" :class="shown && 'fade-in-up stagger-5'">
                <div class="w-12 h-12 rounded-xl border border-primary/20 flex items-center justify-center mb-5 group-hover:bg-primary/5 transition-colors">
                    <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-lg text-on-surface mb-2">Preservation Numerique</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Face a l'exode rural et aux mariages exogamiques, YOBAKOKO preserve ce patrimoine culturel immateriels pour les generations futures.
                </p>
            </div>

            {{-- Feature 6 : Recherche --}}
            <div class="reveal bg-surface rounded-2xl p-8 border border-outline-variant/20 card-elevated group" :class="shown && 'fade-in-up stagger-6'">
                <div class="w-12 h-12 rounded-xl border border-secondary/20 flex items-center justify-center mb-5 group-hover:bg-secondary/5 transition-colors">
                    <svg class="w-6 h-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-lg text-on-surface mb-2">Projet Scientifique</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Issue de la recherche universitaire a Dschang, cette plateforme allie intelligence artificielle et savoir traditionnel pour une preservation rigoureuse.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- COMMENT CA MARCHE - Section bleu marine style UdeM --}}
<section class="py-28 lg:py-32 bg-section-dark relative overflow-hidden" x-data="{ shown: false }" x-intersect.once="shown = true">
    {{-- Decorative circles --}}
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 animate-float"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3 animate-float" style="animation-delay: 2s"></div>

    <div class="relative max-w-7xl mx-auto px-4 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 lg:mb-20">
            <div class="reveal" :class="shown && 'fade-in-up'">
                <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary text-primary-dark text-xs font-bold tracking-wider uppercase mb-6">
                    Processus
                </span>
            </div>
            <div class="reveal" :class="shown && 'fade-in-up stagger-1'">
                <h2 class="font-sans font-bold tracking-tight leading-tight text-white text-3xl sm:text-4xl lg:text-5xl text-balance">
                    Comment ca marche ?
                </h2>
            </div>
            <div class="reveal" :class="shown && 'fade-in-up stagger-2'">
                <p class="text-white/70 leading-relaxed text-lg">
                    Trois etapes simples pour acceder au savoir ancestral Ndab.
                </p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8 relative">
            {{-- Connecting line (desktop) --}}
            <div class="hidden md:block absolute top-8 left-[20%] right-[20%] h-px bg-gradient-to-r from-primary-light/30 via-secondary/30 to-primary-light/30 line-draw" :class="shown && 'active'"></div>

            {{-- Etape 1 --}}
            <div class="text-center reveal" :class="shown && 'fade-in-up stagger-2'">
                <div class="w-16 h-16 rounded-full bg-primary text-white font-display font-bold text-2xl flex items-center justify-center mx-auto mb-6 ring-4 ring-primary/30">
                    1
                </div>
                <h3 class="font-display font-bold text-lg text-white mb-2">Posez votre question</h3>
                <p class="text-sm text-white/60 leading-relaxed">
                    Ecrivez en francais ou en Medumba. Demandez l'origine d'un nom, les liens de parente, ou les traditions d'un village.
                    
                </p>
            </div>

            {{-- Etape 2 --}}
            <div class="text-center reveal" :class="shown && 'fade-in-up stagger-4'">
                <div class="w-16 h-16 rounded-full bg-secondary text-primary-dark font-display font-bold text-2xl flex items-center justify-center mx-auto mb-6 ring-4 ring-secondary/30">
                    2
                </div>
                <h3 class="font-display font-bold text-lg text-white mb-2">L'IA analyse le graphe</h3>
                <p class="text-sm text-white/60 leading-relaxed">
                    Notre agent interroge le graphe de connaissances Ndab via la technologie KG-RAG pour trouver les informations les plus pertinentes.
                </p>
            </div>

            {{-- Etape 3 --}}
            <div class="text-center reveal" :class="shown && 'fade-in-up stagger-6'">
                <div class="w-16 h-16 rounded-full bg-primary-light text-white font-display font-bold text-2xl flex items-center justify-center mx-auto mb-6 ring-4 ring-primary-light/30">
                    3
                </div>
                <h3 class="font-display font-bold text-lg text-white mb-2">Recevez une reponse fiable</h3>
                <p class="text-sm text-white/60 leading-relaxed">
                    Une reponse detaillee, sourcee et contextualisee sur votre Ndab, avec les liens vers les villages et lignees associes.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- CTA SECTION avec video en fond --}}
<section class="relative py-28 lg:py-32 overflow-hidden" x-data="{ shown: false }" x-intersect.once="shown = true">
    {{-- Video background --}}
    <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline aria-hidden="true">
        <source src="{{ asset('video/Video baganter  1.mp4') }}" type="video/mp4">
    </video>
    {{-- Overlay bleu marine --}}
    <div class="absolute inset-0 bg-primary-dark/80"></div>

    <div class="relative max-w-4xl mx-auto px-4 lg:px-8 text-center">
        <div class="reveal" :class="shown && 'scale-in'">
            <h2 class="font-sans font-bold tracking-tight leading-tight text-white text-3xl sm:text-4xl lg:text-5xl text-balance">
                Pret a decouvrir votre heritage ?
            </h2>
        </div>
        <div class="reveal" :class="shown && 'fade-in-up stagger-2'">
            <p class="text-white/70 max-w-lg mx-auto mb-8 leading-relaxed">
                Commencez votre exploration du patrimoine Ndab des maintenant. L'Agent Ndab est disponible 24h/24 pour repondre a vos questions.
            </p>
        </div>
        <div class="reveal" :class="shown && 'fade-in-up stagger-3'">
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('chat') }}" class="btn-gold rounded-xl text-base">
                    Commencer la conversation
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="{{ route('about') }}" class="btn-arrow px-8 py-4 border-2 border-white/30 text-white rounded-xl hover:bg-white/10 transition-colors text-base">
                    En savoir plus
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function counterStats() {
    return {
        count1: 0,
        count2: 0,
        count3: 0,
        startCounting() {
            this.animateCount('count1', 500, 2000);
            this.animateCount('count2', 15, 1800);
            this.animateCount('count3', 2, 1000);
        },
        animateCount(prop, target, duration) {
            const start = performance.now();
            const step = (now) => {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                this[prop] = Math.round(eased * target);
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }
    };
}

function chatPreview() {
    return {
        step: 0,
        startAnimation() {
            this.runCycle();
        },
        runCycle() {
            this.step = 0;
            setTimeout(() => this.step = 1, 800);
            setTimeout(() => this.step = 2, 1800);
            setTimeout(() => this.step = 3, 3200);
            setTimeout(() => this.runCycle(), 7000);
        }
    };
}
</script>
@endpush
