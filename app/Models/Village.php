<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Village extends Model
{
    protected $fillable = ['nom', 'chefferie_id'];

    public function chefferie(): BelongsTo
    {
        return $this->belongsTo(Chefferie::class);
    }

    public function ndabs(): BelongsToMany
    {
        return $this->belongsToMany(Ndab::class, 'ndab_village');
    }
}
