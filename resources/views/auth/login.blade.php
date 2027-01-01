@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<section class="form-shell">
    <p class="eyebrow">Welcome back</p><h1>Sign in</h1><p>Enter your account details to continue to the journal.</p>
    <form class="form-stack" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
        <label class="check-row"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
        <button class="button" type="submit">Sign in</button>
    </form>
    <p class="muted" style="margin:20px 0 0"><a href="{{ route('password.request') }}">Forgot your password?</a></p>
    <p class="muted" style="margin:8px 0 0">New here? <a href="{{ route('register') }}">Create an account</a></p>
</section>
@endsection
