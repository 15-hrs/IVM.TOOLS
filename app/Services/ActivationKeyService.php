<?php

namespace App\Services;

use App\Models\Activation;
use App\Models\ActivationKey;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ActivationKeyService
{
    public function activate(User $user, string $plainKey): void
    {
        if ($user->is_active) {
            throw ValidationException::withMessages([
                'activation_key' => 'This account is already activated.',
            ]);
        }

        $normalized = $this->normalize($plainKey);
        $digest = $this->digest($normalized);

        DB::transaction(function () use ($user, $normalized, $digest) {
            $key = ActivationKey::where('lookup_digest', $digest)->lockForUpdate()->first();
            if (! $key || ! Hash::check($normalized, $key->key_hash) || ! $key->isUsable()) {
                throw ValidationException::withMessages([
                    'activation_key' => 'That key is invalid, expired, disabled, or has reached its usage limit.',
                ]);
            }

            if ($key->activations()->where('user_id', $user->id)->exists()) {
                throw ValidationException::withMessages([
                    'activation_key' => 'This account has already used that activation key.',
                ]);
            }

            Activation::create([
                'user_id' => $user->id,
                'activation_key_id' => $key->id,
                'status' => 'active',
                'activated_at' => now(),
            ]);
            $user->update(['is_active' => true]);
        });
    }

    public function create(
        User $creator,
        ?string $requestedKey,
        ?string $label,
        ?int $usageLimit,
        mixed $expiresAt
    ): array {
        $plainKey = $requestedKey ? trim($requestedKey) : $this->generate();
        $normalized = $this->normalize($plainKey);
        $digest = $this->digest($normalized);

        if (ActivationKey::where('lookup_digest', $digest)->exists()) {
            throw ValidationException::withMessages(['key' => 'That activation key already exists.']);
        }

        $activationKey = ActivationKey::create([
            'created_by' => $creator->id,
            'lookup_digest' => $digest,
            'key_hash' => Hash::make($normalized),
            'label' => $label,
            'usage_limit' => $usageLimit,
            'expires_at' => $expiresAt,
        ]);

        return ['activationKey' => $activationKey, 'plainKey' => $plainKey];
    }

    public function manuallyActivate(User $user, User $admin): void
    {
        DB::transaction(function () use ($user, $admin) {
            if (! $user->is_active) {
                Activation::create([
                    'user_id' => $user->id,
                    'activated_by' => $admin->id,
                    'status' => 'active',
                    'activated_at' => now(),
                ]);
                $user->update(['is_active' => true]);
            }
        });
    }

    public function deactivate(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->activations()->where('status', 'active')->latest('activated_at')->first()
                ?->update(['status' => 'deactivated', 'deactivated_at' => now()]);
            $user->update(['is_active' => false]);
        });
    }

    public function normalize(string $key): string
    {
        return mb_strtolower(trim($key));
    }

    private function generate(): string
    {
        return collect(range(1, 4))
            ->map(fn () => Str::upper(Str::random(5)))
            ->implode('-');
    }

    private function digest(string $key): string
    {
        return hash_hmac('sha256', $key, (string) config('app.key'));
    }
}
