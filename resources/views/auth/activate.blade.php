@extends('layouts.app')
@section('title', 'Activate access')
@section('content')
<section class="form-shell">
    <p class="eyebrow">One last step</p><h1>Enter your key</h1>
    <p>Your account is registered, but the journal is private. Enter the activation key you received to unlock your access.</p>
    <form class="form-stack" method="POST" action="{{ route('activation.store') }}">
        @csrf
        <div class="field"><label for="activation_key">Activation key</label><input id="activation_key" name="activation_key" required maxlength="100" autocomplete="off" autofocus aria-describedby="key-help">@error('activation_key')<span class="error-text">{{ $message }}</span>@enderror<span id="key-help" class="muted">Keys are case-insensitive. Contact the site administrator if you need an invitation.</span></div>
        <button class="button" type="submit">Activate account</button>
    </form>
</section>
@endsection
