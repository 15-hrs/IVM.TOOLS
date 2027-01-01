@extends('layouts.app')
@section('title', 'Create an account')
@section('content')
<section class="form-shell">
    <p class="eyebrow">Private journal</p><h1>Create account</h1><p>Register first. You will need an activation key to read the journal.</p>
    <form class="form-stack" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name"></div>
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required minlength="6" pattern="(?=(?:[^0-9]*[0-9]){3}).{6,}" title="Use at least 6 characters and 3 digits" autocomplete="new-password"><span class="muted">Use at least 6 characters and 3 digits.</span></div>
        <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
        <button class="button" type="submit">Create account</button>
    </form>
    <p class="muted" style="margin:20px 0 0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</section>
@endsection
