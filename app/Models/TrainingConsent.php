<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingConsent extends Model
{
    protected $fillable = ['user_id', 'consent_given', 'consent_type', 'consented_at', 'revoked_at'];

    protected function casts(): array
    {
        return [
            'consent_given' => 'boolean',
            'consented_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
