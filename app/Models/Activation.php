<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activation extends Model
{
    protected $fillable = [
        'user_id', 'activation_key_id', 'activated_by', 'status', 'activated_at', 'deactivated_at',
    ];

    protected function casts(): array
    {
        return ['activated_at' => 'datetime', 'deactivated_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function key(): BelongsTo
    {
        return $this->belongsTo(ActivationKey::class, 'activation_key_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by');
    }
}
