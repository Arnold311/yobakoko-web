<?php

namespace App\Http\Controllers;

use App\Models\Chefferie;
use App\Models\Ndab;
use App\Models\Theme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NdabController extends Controller
{
    public function index(): View
    {
        $themes = Theme::orderBy('numero_tableau')->get(['id', 'nom', 'numero_tableau']);
        $chefferies = Chefferie::where('nom', '!=', 'INCONNUE')
            ->orderBy('nom')
            ->get(['id', 'nom']);

        $counts = [
            'total' => Ndab::count(),
            'terrain' => Ndab::where('source', 'terrain')->count(),
            'catalogue' => Ndab::where('source', 'pdf_tableau2')->count(),
        ];

        return view('pages.explorer', compact('themes', 'chefferies', 'counts'));
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:200',
            'source' => 'nullable|in:terrain,pdf_tableau2,thematique',
            'type' => 'nullable|string|max:20',
            'theme_id' => 'nullable|integer|exists:themes,id',
            'chefferie_id' => 'nullable|integer|exists:chefferies,id',
            'page' => 'nullable|integer|min:1',
        ]);

        $query = Ndab::query()
            ->with([
                'chefferieOrigine:id,nom',
                'themes:id,nom',
                'familles:id,nom_mveu,type_famille',
            ]);

        if ($search = $validated['search'] ?? null) {
            $term = '%'.mb_strtolower($search).'%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(nom_medumba) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(COALESCE(prononciation, \'\')) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(COALESCE(traduction_fr, \'\')) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(COALESCE(composition, \'\')) LIKE ?', [$term]);
            });
        }

        if ($source = $validated['source'] ?? null) {
            $query->where('source', $source);
        }

        if ($type = $validated['type'] ?? null) {
            if ($type === 'mekat') {
                $query->whereIn('type_ndab', ['mekat_fils', 'mekat_fille']);
            } else {
                $query->where('type_ndab', $type);
            }
        }

        if ($themeId = $validated['theme_id'] ?? null) {
            $query->whereHas('themes', fn ($q) => $q->where('themes.id', $themeId));
        }

        if ($chefferieId = $validated['chefferie_id'] ?? null) {
            $query->where('chefferie_origine_id', $chefferieId);
        }

        $ndabs = $query->orderBy('nom_medumba')->paginate(24);

        return response()->json([
            'data' => $ndabs->getCollection()->map(fn (Ndab $n) => $this->formatNdab($n))->values(),
            'meta' => [
                'total' => $ndabs->total(),
                'per_page' => $ndabs->perPage(),
                'current_page' => $ndabs->currentPage(),
                'last_page' => $ndabs->lastPage(),
            ],
        ]);
    }

    public function show(Ndab $ndab): JsonResponse
    {
        $ndab->load(['chefferieOrigine', 'themes', 'familles.chefferieResidence', 'villages']);

        return response()->json([
            'id' => $ndab->id,
            'nom' => $ndab->prononciation ?: $ndab->nom_medumba,
            'nom_medumba' => $ndab->nom_medumba,
            'prononciation' => $ndab->prononciation,
            'composition' => $ndab->composition,
            'traduction_fr' => $ndab->traduction_fr,
            'type_ndab' => $ndab->type_ndab,
            'source' => $ndab->source,
            'numero_pdf' => $ndab->numero_pdf,
            'chefferie' => $ndab->chefferieOrigine?->nom,
            'themes' => $ndab->themes->map(fn (Theme $t) => [
                'id' => $t->id,
                'nom' => $t->nom,
                'numero_tableau' => $t->numero_tableau,
            ]),
            'familles' => $ndab->familles->map(fn ($f) => [
                'nom_mveu' => $f->nom_mveu,
                'type_famille' => $f->type_famille,
                'chefferie' => $f->chefferieResidence?->nom,
            ]),
            'villages' => $ndab->villages->pluck('nom'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatNdab(Ndab $ndab): array
    {
        return [
            'id' => $ndab->id,
            'nom' => $ndab->prononciation ?: $ndab->nom_medumba,
            'nom_medumba' => $ndab->nom_medumba,
            'traduction_fr' => $ndab->traduction_fr,
            'composition' => $ndab->composition,
            'type_ndab' => $ndab->type_ndab,
            'source' => $ndab->source,
            'chefferie' => $ndab->chefferieOrigine?->nom,
            'themes' => $ndab->themes->pluck('nom'),
            'familles' => $ndab->familles->map(fn ($f) => [
                'nom' => $f->nom_mveu,
                'type' => $f->type_famille,
            ]),
        ];
    }
}
