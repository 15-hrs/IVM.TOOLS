<?php

namespace App\Http\Controllers;

use App\Models\ActivationKey;
use App\Services\ActivationKeyService;
use Illuminate\Http\Request;

class AdminActivationKeyController extends Controller
{
    public function index()
    {
        return view('admin.activation-keys', [
            'keys' => ActivationKey::with(['creator', 'activations.user'])->latest()->paginate(15),
        ]);
    }

    public function store(Request $request, ActivationKeyService $service)
    {
        $data = $request->validate([
            'key' => ['nullable', 'string', 'min:8', 'max:100', 'regex:/^[A-Za-z0-9-]+$/'],
            'label' => ['nullable', 'string', 'max:120'],
            'usage_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);
        $result = $service->create(
            $request->user(),
            $data['key'] ?? null,
            $data['label'] ?? null,
            isset($data['usage_limit']) ? (int) $data['usage_limit'] : null,
            $data['expires_at'] ?? null
        );

        return redirect()->route('admin.activation-keys.index')
            ->with('new_activation_key', $result['plainKey'])
            ->with('success', 'Key created. Copy it now; the plain-text key will not be shown again.');
    }

    public function revoke(ActivationKey $activationKey)
    {
        $activationKey->update(['revoked_at' => now()]);

        return back()->with('success', 'Activation key revoked.');
    }
}
