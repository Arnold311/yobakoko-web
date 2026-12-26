@extends('layouts.app')

@section('title', 'Administration')
@section('description', 'Panneau d\'administration du systeme KG-RAG YOBAKOKO. Gestion du graphe de connaissances et des documents.')

@section('content')

<div class="pt-20 lg:pt-24" x-data="adminApp()">
    {{-- Header --}}
    <section class="bg-gradient-to-r from-inverse-surface to-primary-dark text-inverse-on-surface">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold text-balance">Administration</h1>
                    <p class="text-inverse-on-surface/60 text-sm mt-1">Gestion du moteur KG-RAG et des ressources Ndab</p>
                </div>
                <button @click="chargerStatut()" :disabled="chargement" class="inline-flex items-center gap-2 px-4 py-2 bg-inverse-on-surface/10 border border-inverse-on-surface/20 rounded-xl text-sm font-medium hover:bg-inverse-on-surface/20 transition-colors disabled:opacity-50">
                    <svg aria-hidden="true" class="w-4 h-4" :class="chargement && 'animate-spin'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Actualiser
                </button>
            </div>
        </div>
    </section>

    {{-- Message feedback --}}
    <div x-show="message" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="max-w-7xl mx-auto px-4 lg:px-8 mt-4">
        <div class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm" :class="messageSucces ? 'bg-tertiary/10 text-tertiary border border-tertiary/20' : 'bg-error/10 text-error border border-error/20'">
            <svg x-show="messageSucces" aria-hidden="true" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg x-show="!messageSucces" aria-hidden="true" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-text="message"></span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">
        {{-- Loader --}}
        <div x-show="chargement && !statut" class="flex items-center justify-center py-24">
            <div class="flex flex-col items-center gap-4">
                <svg aria-hidden="true" class="w-8 h-8 text-primary animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span class="text-sm text-on-surface-variant">Chargement du statut...</span>
            </div>
        </div>

        {{-- Contenu principal --}}
        <div x-show="statut || !chargement" class="space-y-8">

            {{-- Statistiques base locale --}}
            <div class="bg-surface-container rounded-2xl border border-outline-variant/20 overflow-hidden">
                <div class="px-6 py-4 border-b border-outline-variant/20 flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-primary"></div>
                    <h2 class="font-display font-bold text-lg text-on-surface">Base de donnees locale</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-gradient-primary">{{ $stats['ndabs'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Ndab total</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-tertiary">{{ $stats['ndabs_terrain'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Terrain</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-secondary">{{ $stats['ndabs_catalogue'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Catalogue PDF</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-primary">{{ $stats['themes'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Themes</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-on-surface">{{ $stats['chefferies'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Chefferies</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-on-surface">{{ $stats['familles'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Familles</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-on-surface">{{ $stats['villages'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Villages</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-on-surface">{{ $stats['ndabs_thematique'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Thematiques</span>
                        </div>
                        <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center">
                            <span class="font-display text-2xl font-bold text-primary">{{ $stats['users'] }}</span>
                            <span class="block text-xs text-on-surface-variant mt-1 font-medium">Utilisateurs</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Carte Statut du moteur --}}
            <div class="bg-surface-container rounded-2xl border border-outline-variant/20 overflow-hidden">
                <div class="px-6 py-4 border-b border-outline-variant/20 flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full" :class="statut && statut.graphe_actif ? 'bg-tertiary' : 'bg-secondary-container'"></div>
                    <h2 class="font-display font-bold text-lg text-on-surface">Statut du moteur KG-RAG</h2>
                </div>
                <div class="p-6">
                    <template x-if="statut">
                        <div>
                            <p class="text-sm text-on-surface-variant mb-4">
                                Graphe actif :
                                <span x-show="statut.graphe_actif" class="font-semibold text-tertiary" x-text="statut.graphe_actif"></span>
                                <span x-show="!statut.graphe_actif" class="font-medium text-secondary">Aucun graphe charge</span>
                            </p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center stat-card-primary">
                                    <span class="font-display text-2xl font-bold text-gradient-primary" x-text="statut.stats_graphe?.triplets_total ?? 0"></span>
                                    <span class="block text-xs text-on-surface-variant mt-1 font-medium">Triplets RDF</span>
                                </div>
                                <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center stat-card-secondary">
                                    <span class="font-display text-2xl font-bold text-secondary" x-text="statut.stats_graphe?.classes ?? 0"></span>
                                    <span class="block text-xs text-on-surface-variant mt-1 font-medium">Classes</span>
                                </div>
                                <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center stat-card-tertiary">
                                    <span class="font-display text-2xl font-bold text-tertiary" x-text="statut.nb_passages ?? 0"></span>
                                    <span class="block text-xs text-on-surface-variant mt-1 font-medium">Passages indexes</span>
                                </div>
                                <div class="bg-surface rounded-xl p-4 border border-outline-variant/20 text-center stat-card-neutral">
                                    <span class="font-display text-2xl font-bold text-on-surface" x-text="statut.documents?.length ?? 0"></span>
                                    <span class="block text-xs text-on-surface-variant mt-1 font-medium">Documents</span>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template x-if="!statut">
                        <div class="text-center py-6">
                            <p class="text-sm text-on-surface-variant">Impossible de charger le statut. Verifiez la connexion au serveur.</p>
                            <button @click="chargerStatut()" class="mt-3 text-sm text-primary hover:underline font-medium">Reessayer</button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                {{-- Section Graphe OWL --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-6 rounded-full bg-gradient-to-b from-primary to-primary-dark"></div>
                        <h3 class="font-display font-bold text-lg text-on-surface">Graphe de Connaissances OWL</h3>
                    </div>

                    {{-- Upload OWL --}}
                    <div class="bg-surface rounded-2xl border border-outline-variant/20 p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-sm text-on-surface">Charger un fichier OWL</h4>
                                <p class="text-xs text-on-surface-variant mt-1">Genere par le Pilier 1 de CHRONOS (RDB &rarr; OWL)</p>
                            </div>
                            <label class="shrink-0 inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary text-sm font-medium rounded-xl hover:bg-primary-dark transition-colors cursor-pointer">
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                Charger
                                <input type="file" accept=".owl,.rdf,.xml" class="hidden" @change="uploadFichier($event, 'owl')">
                            </label>
                        </div>
                    </div>

                    {{-- Liste fichiers OWL --}}
                    <template x-if="statut && statut.fichiers_owl && statut.fichiers_owl.length > 0">
                        <div class="space-y-2">
                            <template x-for="fichier in statut.fichiers_owl" :key="fichier">
                                <div class="flex items-center gap-3 bg-surface rounded-xl border border-outline-variant/20 px-4 py-3">
                                    <svg aria-hidden="true" class="w-5 h-5 shrink-0" :class="fichier === statut.graphe_actif ? 'text-tertiary' : 'text-on-surface-variant/40'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                    </svg>
                                    <span class="flex-1 text-sm truncate" :class="fichier === statut.graphe_actif ? 'font-semibold text-on-surface' : 'text-on-surface-variant'" x-text="fichier"></span>
                                    <span x-show="fichier === statut.graphe_actif" class="px-2 py-0.5 bg-tertiary/10 text-tertiary text-xs font-medium rounded-lg">actif</span>
                                    <button @click="supprimerRessource(fichier, 'owl')" class="p-1 text-error/60 hover:text-error transition-colors" title="Supprimer" aria-label="Supprimer ce fichier">
                                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                {{-- Section Documents --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-6 rounded-full bg-gradient-to-b from-secondary to-secondary-container"></div>
                        <h3 class="font-display font-bold text-lg text-on-surface">Documents de Reference Ndab</h3>
                    </div>

                    {{-- Upload Document --}}
                    <div class="bg-surface rounded-2xl border border-outline-variant/20 p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-6 h-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-sm text-on-surface">Ajouter un document PDF</h4>
                                <p class="text-xs text-on-surface-variant mt-1">Articles, etudes de terrain, vocabulaire Ndab valide</p>
                            </div>
                            <label class="shrink-0 inline-flex items-center gap-2 px-4 py-2 bg-secondary text-on-secondary text-sm font-medium rounded-xl hover:opacity-90 transition-colors cursor-pointer">
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                Charger
                                <input type="file" accept=".pdf" class="hidden" @change="uploadFichier($event, 'document')">
                            </label>
                        </div>
                    </div>

                    {{-- Liste documents --}}
                    <template x-if="statut && statut.documents && statut.documents.length > 0">
                        <div class="space-y-2">
                            <template x-for="doc in statut.documents" :key="doc">
                                <div class="flex items-center gap-3 bg-surface rounded-xl border border-outline-variant/20 px-4 py-3">
                                    <svg aria-hidden="true" class="w-5 h-5 text-on-surface-variant/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                    <span class="flex-1 text-sm text-on-surface-variant truncate" x-text="doc"></span>
                                    <button @click="supprimerRessource(doc, 'document')" class="p-1 text-error/60 hover:text-error transition-colors" title="Supprimer" aria-label="Supprimer ce document">
                                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Console SPARQL --}}
            <div class="bg-surface rounded-2xl border border-outline-variant/20 overflow-hidden">
                <div class="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-6 rounded-full bg-gradient-to-b from-tertiary to-tertiary-container"></div>
                        <h3 class="font-display font-bold text-lg text-on-surface">Console SPARQL</h3>
                    </div>
                    <button @click="executerSparql()" :disabled="!requeteSparql.trim() || sparqlLoading" class="inline-flex items-center gap-2 px-4 py-2 bg-tertiary text-on-tertiary text-sm font-medium rounded-xl hover:opacity-90 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Executer
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <label for="sparql-query" class="sr-only">Requete SPARQL</label>
                    <textarea
                        id="sparql-query"
                        x-model="requeteSparql"
                        rows="5"
                        placeholder="SELECT ?sujet ?predicat ?objet WHERE { ?sujet ?predicat ?objet } LIMIT 10"
                        class="w-full px-4 py-3 bg-inverse-surface text-inverse-on-surface font-mono text-sm rounded-xl border border-outline-variant/20 resize-y focus:outline-none focus:ring-2 focus:ring-tertiary/20 placeholder-inverse-on-surface/30"
                    ></textarea>

                    {{-- Resultats SPARQL --}}
                    <div x-show="sparqlLoading" class="flex items-center gap-2 text-sm text-on-surface-variant">
                        <svg aria-hidden="true" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Execution en cours...
                    </div>

                    <div x-show="sparqlResultats !== null && !sparqlLoading">
                        <template x-if="sparqlResultats && sparqlResultats.length > 0">
                            <div class="overflow-x-auto rounded-xl border border-outline-variant/20">
                                <table class="w-full text-sm">
                                    <thead class="bg-surface-container">
                                        <tr>
                                            <template x-for="key in sparqlResultats.length > 0 ? Object.keys(sparqlResultats[0]) : []" :key="key">
                                                <th class="px-4 py-2 text-left font-semibold text-on-surface text-xs uppercase tracking-wider" x-text="key"></th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(row, i) in sparqlResultats" :key="i">
                                            <tr class="border-t border-outline-variant/10">
                                                <template x-for="key in Object.keys(row)" :key="key">
                                                    <td class="px-4 py-2 text-on-surface-variant text-xs font-mono truncate max-w-[200px]" x-text="row[key]"></td>
                                                </template>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                                <div class="px-4 py-2 bg-surface-container text-xs text-on-surface-variant border-t border-outline-variant/10">
                                    <span x-text="sparqlResultats.length"></span> resultats
                                </div>
                            </div>
                        </template>
                        <template x-if="sparqlResultats && sparqlResultats.length === 0">
                            <p class="text-sm text-on-surface-variant text-center py-4">Aucun resultat pour cette requete.</p>
                        </template>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function adminApp() {
    return {
        statut: null,
        chargement: false,
        message: null,
        messageSucces: true,
        requeteSparql: '',
        sparqlResultats: null,
        sparqlLoading: false,
        apiBaseUrl: 'https://yobakoko-production.up.railway.app',

        init() {
            this.chargerStatut();
        },

        afficherMessage(msg, succes) {
            this.message = msg;
            this.messageSucces = succes;
            setTimeout(() => { this.message = null; }, 4000);
        },

        async chargerStatut() {
            this.chargement = true;
            try {
                const response = await fetch(`${this.apiBaseUrl}/admin/statut`);
                if (response.ok) {
                    this.statut = await response.json();
                } else {
                    this.statut = null;
                    this.afficherMessage('Impossible de charger le statut du serveur', false);
                }
            } catch (error) {
                this.statut = null;
                this.afficherMessage('Serveur inaccessible. Verifiez la connexion.', false);
            } finally {
                this.chargement = false;
            }
        },

        async uploadFichier(event, type) {
            const file = event.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);

            this.chargement = true;
            try {
                const endpoint = type === 'owl' ? '/admin/upload-owl' : '/admin/upload-document';
                const response = await fetch(`${this.apiBaseUrl}${endpoint}`, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    const data = await response.json();
                    this.afficherMessage(data.message || `${file.name} charge avec succes`, true);
                    await this.chargerStatut();
                } else {
                    this.afficherMessage(`Erreur lors du chargement de ${file.name}`, false);
                }
            } catch (error) {
                this.afficherMessage('Erreur de connexion au serveur', false);
            } finally {
                this.chargement = false;
                event.target.value = '';
            }
        },

        async supprimerRessource(nom, type) {
            if (!confirm(`Supprimer "${nom}" ?`)) return;

            try {
                const response = await fetch(`${this.apiBaseUrl}/admin/supprimer/${type}/${nom}`, {
                    method: 'DELETE'
                });

                if (response.ok) {
                    this.afficherMessage(`${nom} supprime`, true);
                    await this.chargerStatut();
                } else {
                    this.afficherMessage('Erreur lors de la suppression', false);
                }
            } catch (error) {
                this.afficherMessage('Erreur de connexion au serveur', false);
            }
        },

        async executerSparql() {
            if (!this.requeteSparql.trim()) return;

            this.sparqlLoading = true;
            this.sparqlResultats = null;
            try {
                const response = await fetch(`${this.apiBaseUrl}/admin/sparql`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ requete: this.requeteSparql })
                });

                if (response.ok) {
                    const data = await response.json();
                    this.sparqlResultats = data.resultats || [];
                } else {
                    this.afficherMessage('Erreur lors de l\'execution SPARQL', false);
                    this.sparqlResultats = [];
                }
            } catch (error) {
                this.afficherMessage('Erreur de connexion au serveur', false);
                this.sparqlResultats = [];
            } finally {
                this.sparqlLoading = false;
            }
        }
    };
}
</script>
@endpush
