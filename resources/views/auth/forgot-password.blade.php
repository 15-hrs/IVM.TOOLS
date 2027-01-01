@extends('layouts.app')
@section('title', 'Reset password')
@section('content')
<section class="form-shell">
    <p class="eyebrow">Account access</p><h1>Reset password</h1><p>We will email a password reset link if the address belongs to an account.</p>
    <form class="form-stack" method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <button class="button" type="submit">Send reset link</button>
    </form>
</section>
@endsection
