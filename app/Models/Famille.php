<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Famille extends Model
{
    protected $fillable = ['nom_mveu', 'quartier', 'type_famille', 'chefferie_residence_id', 'chefferie_origine_id'];

    public function chefferieResidence(): BelongsTo
    {
        return $this->belongsTo(Chefferie::class, 'chefferie_residence_id');
    }

    public function chefferieOrigine(): BelongsTo
    {
        return $this->belongsTo(Chefferie::class, 'chefferie_origine_id');
    }

    public function ndabs(): BelongsToMany
    {
        return $this->belongsToMany(Ndab::class, 'famille_ndab');
    }
}
