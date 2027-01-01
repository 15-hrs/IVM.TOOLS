@extends('layouts.app')
@section('title', 'Activation keys')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Private access</p><h1>Activation keys</h1>
        @if(session('new_activation_key'))
            <div class="key-display" role="status"><strong>Copy this key now. It will not be shown again.</strong><p><code>{{ session('new_activation_key') }}</code></p></div>
        @endif
        <form class="admin-form" method="POST" action="{{ route('admin.activation-keys.store') }}">
            @csrf<h2>Create an invitation key</h2>
            <div class="form-grid">
                <div class="field"><label for="key">Custom key <span class="muted">(optional; leave blank to generate)</span></label><input id="key" name="key" value="{{ old('key') }}" minlength="8" maxlength="100" pattern="[A-Za-z0-9-]+" autocomplete="off"></div>
                <div class="field"><label for="label">Internal label</label><input id="label" name="label" value="{{ old('label') }}" maxlength="120" placeholder="Newsletter readers"></div>
                <div class="field"><label for="usage_limit">Usage limit <span class="muted">(blank means unlimited)</span></label><input id="usage_limit" type="number" name="usage_limit" value="{{ old('usage_limit') }}" min="1" max="1000000"></div>
                <div class="field"><label for="expires_at">Expiration date</label><input id="expires_at" type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"></div>
            </div>
            <p class="muted">Keys are hashed at rest. The plain-text value appears only once after creation.</p>
            <button class="button" type="submit">Create key</button>
        </form>
        <div class="section-heading" style="margin-top:32px"><h2>Key history</h2></div>
        @if($keys->isNotEmpty())
            <div class="table-wrap"><table><thead><tr><th>Label / digest</th><th>Usage</th><th>Expires</th><th>Created by</th><th>Status</th></tr></thead><tbody>
                @foreach($keys as $key)
                    <tr>
                        <td>{{ $key->label ?: 'Invitation key' }}<br><span class="muted">••••{{ substr($key->lookup_digest, 0, 10) }}</span></td>
                        <td>{{ $key->activations->count() }}{{ $key->usage_limit ? ' / '.$key->usage_limit : ' / unlimited' }}
                            @if($key->activations->isNotEmpty())<details><summary>View users</summary><ul>@foreach($key->activations as $activation)<li>{{ $activation->user?->name ?? 'Deleted user' }} · {{ $activation->activated_at->format('M j, Y') }}</li>@endforeach</ul></details>@endif
                        </td>
                        <td>{{ $key->expires_at?->format('M j, Y H:i') ?? 'Never' }}</td>
                        <td>{{ $key->creator?->name ?? 'System' }}</td>
                        <td>
                            @if($key->revoked_at)
                                Revoked
                            @elseif($key->expires_at?->isPast())
                                Expired
                            @elseif($key->usage_limit && $key->activations->count() >= $key->usage_limit)
                                Used up
                            @else
                                Active
                                <form method="POST" action="{{ route('admin.activation-keys.revoke', $key) }}">@csrf @method('PATCH')<button class="button button-danger button-small" type="submit">Revoke</button></form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody></table></div>
            {{ $keys->links('components.pagination') }}
        @else
            <div class="empty-state">No activation keys created.</div>
        @endif
    </section>
</div>
@endsection
