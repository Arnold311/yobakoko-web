<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chefferie extends Model
{
    protected $fillable = ['nom', 'departement', 'arrondissement'];

    public function familles(): HasMany
    {
        return $this->hasMany(Famille::class, 'chefferie_residence_id');
    }

    public function ndabs(): HasMany
    {
        return $this->hasMany(Ndab::class, 'chefferie_origine_id');
    }

    public function villages(): HasMany
    {
        return $this->hasMany(Village::class);
    }
}
