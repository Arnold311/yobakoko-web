<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Theme extends Model
{
    protected $fillable = ['nom', 'numero_tableau', 'description'];

    public function ndabs(): BelongsToMany
    {
        return $this->belongsToMany(Ndab::class, 'ndab_theme');
    }
}
