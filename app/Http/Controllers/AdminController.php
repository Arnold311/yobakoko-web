<?php

namespace App\Http\Controllers;

use App\Models\Chefferie;
use App\Models\Famille;
use App\Models\Ndab;
use App\Models\Theme;
use App\Models\User;
use App\Models\Village;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'ndabs' => Ndab::count(),
            'ndabs_terrain' => Ndab::where('source', 'terrain')->count(),
            'ndabs_catalogue' => Ndab::where('source', 'pdf_tableau2')->count(),
            'ndabs_thematique' => Ndab::where('source', 'thematique')->count(),
            'themes' => Theme::count(),
            'chefferies' => Chefferie::where('nom', '!=', 'INCONNUE')->count(),
            'familles' => Famille::count(),
            'villages' => Village::count(),
        ];

        return view('pages.admin', compact('stats'));
    }
}
