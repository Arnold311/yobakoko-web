<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ndab extends Model
{
    protected $fillable = [
        'nom_medumba',
        'prononciation',
        'composition',
        'traduction_fr',
        'type_ndab',
        'chefferie_origine_id',
        'source',
        'numero_pdf',
    ];

    public function chefferieOrigine(): BelongsTo
    {
        return $this->belongsTo(Chefferie::class, 'chefferie_origine_id');
    }

    public function familles(): BelongsToMany
    {
        return $this->belongsToMany(Famille::class, 'famille_ndab');
    }

    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(Theme::class, 'ndab_theme');
    }

    public function villages(): BelongsToMany
    {
        return $this->belongsToMany(Village::class, 'ndab_village');
    }
}
