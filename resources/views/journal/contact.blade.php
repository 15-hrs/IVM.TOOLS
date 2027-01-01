@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<header class="page-heading">
    <p class="eyebrow">Get in touch</p>
    <h1>Send a note</h1>
    <p>Questions, kind disagreements, and thoughtful messages are welcome.</p>
</header>
<form class="form-shell" method="POST" action="{{ route('journal.contact.store') }}">
    @csrf
    <div class="form-stack">
        <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="120" autocomplete="name">@error('name')<span class="error-text">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255" autocomplete="email">@error('email')<span class="error-text">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="subject">Subject</label><input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="180">@error('subject')<span class="error-text">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="message">Message</label><textarea id="message" name="message" required minlength="10" maxlength="5000">{{ old('message') }}</textarea>@error('message')<span class="error-text">{{ $message }}</span>@enderror</div>
        <button class="button" type="submit">Send message</button>
    </div>
</form>
@endsection
