@extends('layouts.app')

@section('title', 'A propos')
@section('description', 'Decouvrez le projet YOBAKOKO, son equipe de recherche et sa mission de preservation du patrimoine culturel Ndab.')

@section('content')

<div class="pt-20 lg:pt-24">
    {{-- Hero About --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('image/bagante.png') }}" alt="" class="w-full h-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-primary-dark/80"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary text-primary-dark text-xs font-bold tracking-wider uppercase mb-6">
                    Projet de recherche
                </span>
                <h1 class="heading-sans font-bold  text-3xl sm:text-4xl lg:text-5xl mb-6 text-balance text-white">
                    Preserver le patrimoine <span class="text-secondary">Ndab</span> pour les generations futures
                </h1>
                <p class="text-lg text-white/70 leading-relaxed max-w-2xl">
                    YOBAKOKO est ne de la volonte de preserver numeriquement le systeme de noms de gratitude Ndab, un patrimoine culturel immateriels menace par l'exode rural et les mutations sociales dans le departement du Nde, Ouest Cameroun.
                </p>
            </div>
        </div>
    </section>

    {{-- Le Ndab explique --}}
    <section class="py-28 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-start">
              <div>
                  <span class="inline-flex items-center gap-2 px-5 py-2 bg-primary text-white text-xs font-bold tracking-wider uppercase mb-4">Comprendre</span>
                 <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-on-surface mb-6 text-balance leading-tight">
                     Qu'est-ce que le Ndab ?
                 </h2>
            <div class="space-y-4 text-on-surface-variant leading-relaxed">
               <p>
                   Le <strong class="text-on-surface">Ndab</strong> est un système de noms de gratitude propre aux peuples Medumba du département du Ndé. Ce n'est pas un simple nom de famille : c'est un code culturel qui encode l'identité lignagère, l'histoire des villages et les liens de parenté.
               </p>
               <p>
                   Chaque Ndab porte en lui une histoire, un village d'origine, une position dans la hiérarchie sociale, et un réseau de relations avec d'autres Ndab.
               </p>
             <p>
                 Ce système est un patrimoine culturel immatériel d'une richesse exceptionnelle, mais il est menacé par l'exode rural, les mariages exogamiques et la perte de la transmission orale.
             </p>

           <div class="space-y-2 text-sm bg-surface-container rounded-xl p-5 border border-outline-variant/20">
               <p>
                  <strong class="text-on-surface">Ndab féminin</strong> : côté paternel (<em>ngòn</em>) et côté maternel (<em>mâ</em>).
               </p>
             <p>
                <strong class="text-on-surface">Ndab masculin</strong> : côté <em>maternel</em> exclusivement.
              </p>
              <p>
                Le Ndab que le père donne à sa fille est le même que celui que le fils donnera à sa propre fille.
              </p>
            </div>
           </div>
        </div>

                <div class="space-y-6">
                    {{-- Card Regles de transmission --}}
                   <div>
                        <img src="{{ asset('image/regles-transmission.png') }}"
                             alt="Règles de transmission : les garçons reçoivent le Ndab de la mère uniquement, les filles reçoivent le Ndab des deux parents"
                             class="w-full h-auto rounded-xl"
                             loading="lazy">
                    </div>

                    {{-- Card Categories --}}
                    
                </div>
            </div>
        </div>
    </section>

    {{-- portraits avec images universites en defilement --}}
    <section class="bg-section-dark relative overflow-hidden">
        {{-- Images universites en defilement infini --}}
        <div class="absolute inset-0 flex items-center opacity-10" aria-hidden="true">
            <div class="flex animate-scroll-x gap-8 w-max">
                <img src="{{ asset('image/udem.png') }}" alt="" class="h-full max-h-150 w-auto object-cover rounded-xl shrink-0">
                <img src="{{ asset('image/dchang uds.png') }}" alt="" class="h-full max-h-150 w-auto object-cover rounded-xl shrink-0">
                <img src="{{ asset('image/udem.png') }}" alt="" class="h-full max-h-150 w-auto object-cover rounded-xl shrink-0">
                <img src="{{ asset('image/dchang uds.png') }}" alt="" class="h-full max-h-150 w-auto object-cover rounded-xl shrink-0">
                <img src="{{ asset('image/udem.png') }}" alt="" class="h-full max-h-150 w-auto object-cover rounded-xl shrink-0">
                <img src="{{ asset('image/dchang uds.png') }}" alt="" class="h-full max-h-150 w-auto object-cover rounded-xl shrink-0">
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 lg:px-8 py-28 lg:py-32">
            <div class="text-center max-w-2xl mx-auto mb-16 lg:mb-20">
                <span class="inline-flex items-center gap-2 px-5 py-2 bg-secondary text-primary-dark text-xs font-bold tracking-wider uppercase mb-6">
                    Equipe
                </span>
                <h2 class="font-sans text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4 text-balance leading-tight">
                    Equipe de recherche
                </h2>
                <p class="text-white/70 leading-relaxed text-lg">
                    Ce projet est mene dans le cadre d'un travail de recherche a l'Universite de Dschang, Cameroun.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                {{-- Pr Kenmogne Edith Belise --}}
                <div class="group">
                    <div class="relative rounded-xl overflow-hidden bg-primary/20 aspect-3/4 mb-6">
                        <img src="{{ asset('image/Dr kenmogne .png') }}" alt="Dr. Kenmogne Edith Belise" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
                        <span class="absolute bottom-4 left-4 inline-block px-4 py-1.5 bg-secondary text-primary-dark text-xs font-bold">Enseignante-Chercheure</span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-white group-hover:text-secondary transition-colors">Pr. Kenmogne Edith Belise</h3>
                    <p class="text-white/60 text-sm mt-2 leading-relaxed">
                        Enseignante-Chercheure, Departement d'Informatique. Universite de Dschang, Cameroun.
                    </p>
                </div>

                {{-- Pr Roger Nkambou --}}
                <div class="group">
                    <div class="relative rounded-xl overflow-hidden bg-primary/20 aspect-3/4 mb-6">
                        <img src="{{ asset('image/Pr kambou.png') }}" alt="Pr. Roger Nkambou" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
                        <span class="absolute bottom-4 left-4 inline-block px-4 py-1.5 bg-secondary text-primary-dark text-xs font-bold">Enseignant-Chercheur</span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-white group-hover:text-secondary transition-colors">Pr. Roger Nkambou</h3>
                    <p class="text-white/60 text-sm mt-2 leading-relaxed">
                        Enseignant-Chercheur, Departement d'Informatique. UQAM, Universite du Quebec a Montreal, Canada.
                    </p>
                </div>

                {{-- Pr Clementin Tayou Djamegni --}}
                <div class="group">
                    <div class="relative rounded-xl overflow-hidden bg-primary/20 aspect-3/4 mb-6">
                        <img src="{{ asset('image/pr tayou.png') }}" alt="Pr. Clementin Tayou Djamegni" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
                        <span class="absolute bottom-4 left-4 inline-block px-4 py-1.5 bg-secondary text-primary-dark text-xs font-bold">Enseignant-Chercheur</span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-white group-hover:text-secondary transition-colors">Pr. Clementin Tayou Djamegni</h3>
                    <p class="text-white/60 text-sm mt-2 leading-relaxed">
                        Enseignant-Chercheur, Departement d'Informatique. Universite de Dschang, Cameroun.
                    </p>
                </div>

                {{-- Pr Lendja Ngnemzue Ange Bergson --}}
                <div class="group">
                    <div class="relative rounded-xl overflow-hidden bg-primary/20 aspect-3/4 mb-6">
                        <img src="{{ asset('image/pr ange .png') }}" alt="Pr. Lendja Ngnemzue Ange Bergson" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
                        <span class="absolute bottom-4 left-4 inline-block px-4 py-1.5 bg-secondary text-primary-dark text-xs font-bold">Enseignant-Chercheur</span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-white group-hover:text-secondary transition-colors">Pr. Lendja Ngnemzue Ange Bergson</h3>
                    <p class="text-white/60 text-sm mt-2 leading-relaxed">
                        Enseignant-Chercheur, philosophe, politiste et socio-anthropologue. Universite Paris 8, France.
                    </p>
                </div>

                {{-- M. Dongmo Arnold Jospin --}}
                <div class="group">
                    <div class="relative rounded-xl overflow-hidden bg-primary/20 aspect-3/4 mb-6">
                        <img src="{{ asset('image/etudiant.png') }}" alt="M. Dongmo Arnold Jospin" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
                        <span class="absolute bottom-4 left-4 inline-block px-4 py-1.5 bg-secondary text-primary-dark text-xs font-bold">Etudiant chercheur en IA</span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-white group-hover:text-secondary transition-colors">M. Dongmo Arnold Jospin</h3>
                    <p class="text-white/60 text-sm mt-2 leading-relaxed">
                        Specialise en intelligence artificielle, explicabilite des LLM et construction automatisee de graphes de connaissances.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Technologie --}}
   

    {{-- CTA avec image village en fond --}}
    <section class="relative py-28 lg:py-32 overflow-hidden">
        {{-- Image de fond --}}
        <div class="absolute inset-0">
            <img src="{{ asset('image/village-ndab.webp') }}" alt="" class="w-full h-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-primary-dark/75"></div>
        </div>

        <div class="relative max-w-4xl mx-auto px-4 lg:px-8 text-center">
            <h2 class="heading-sans  text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4 text-balance">Envie d'en savoir plus ?</h2>
            <p class="text-white/70 mb-8 max-w-lg mx-auto leading-relaxed">
                L'Agent Ndab est la pour repondre a toutes vos questions sur le patrimoine culturel du departement du Nde.
            </p>
            <a href="{{ route('chat') }}" class="btn-gold rounded-xl text-base">
                Interroger l'Agent Ndab
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </section>
</div>

@endsection
