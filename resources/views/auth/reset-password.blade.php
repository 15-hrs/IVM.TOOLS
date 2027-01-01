@extends('layouts.app')
@section('title', 'Choose a new password')
@section('content')
<section class="form-shell">
    <p class="eyebrow">Account access</p><h1>Choose a new password</h1>
    <form class="form-stack" method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', request('email')) }}" required autocomplete="email"></div>
        <div class="field"><label for="password">New password</label><input id="password" type="password" name="password" required minlength="6" pattern="(?=(?:[^0-9]*[0-9]){3}).{6,}" title="Use at least 6 characters and 3 digits" autocomplete="new-password"><span class="muted">Use at least 6 characters and 3 digits.</span></div>
        <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
        <button class="button" type="submit">Save password</button>
    </form>
</section>
@endsection
