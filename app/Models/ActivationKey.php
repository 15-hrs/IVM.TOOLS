<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivationKey extends Model
{
    protected $fillable = [
        'created_by', 'lookup_digest', 'key_hash', 'label', 'usage_limit', 'expires_at', 'revoked_at',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'revoked_at' => 'datetime'];
    }

    public function activations(): HasMany
    {
        return $this->hasMany(Activation::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isUsable(): bool
    {
        return ! $this->revoked_at && (! $this->expires_at || $this->expires_at->isFuture()) &&
            (! $this->usage_limit || $this->activations()->count() < $this->usage_limit);
    }
}
