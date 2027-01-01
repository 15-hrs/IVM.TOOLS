<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ dark: localStorage.getItem('journal-theme') === 'dark' }" x-bind:class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'A Personal Journal') · {{ config('app.name', 'Personal Journal') }}</title>
    <meta name="description" content="@yield('meta_description', 'A private journal of thoughts, ideas, and notes.')">
    <meta name="theme-color" content="#f8f7f4">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="wordmark" href="{{ route('journal.home') }}">{{ \App\Models\AuthorProfile::first()?->name ?? 'Your Name' }}<span>.</span></a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="{{ route('journal.home') }}" @class(['current' => request()->routeIs('journal.home')])>Home</a>
            <a href="{{ route('journal.index') }}" @class(['current' => request()->routeIs('journal.index', 'journal.show')])>Thoughts</a>
            <a href="{{ route('journal.about') }}" @class(['current' => request()->routeIs('journal.about', 'journal.author')])>About</a>
            <a href="{{ route('journal.contact') }}" @class(['current' => request()->routeIs('journal.contact')])>Contact</a>
        </nav>
        <div class="header-tools">
            @auth
                @if(auth()->user()->isAdmin())
                    <a class="text-link admin-link" href="{{ route('admin.index') }}">Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline-form">@csrf<button class="text-link" type="submit">Sign out</button></form>
            @endauth
            <button type="button" class="theme-toggle" @click="dark = !dark; localStorage.setItem('journal-theme', dark ? 'dark' : 'light')" :aria-pressed="dark.toString()" aria-label="Toggle dark mode"><span x-text="dark ? 'Light' : 'Dark'">Dark</span></button>
        </div>
    </div>
</header>
<main id="main" class="container page-content">
    @if(session('success')) <x-alert>{{ session('success') }}</x-alert> @endif
    @if(session('notice')) <x-alert type="notice">{{ session('notice') }}</x-alert> @endif
    @if(session('error')) <x-alert type="error">{{ session('error') }}</x-alert> @endif
    @if($errors->any())
        <div class="alert alert-error" role="alert"><strong>Check the form and try again.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <a class="wordmark small-wordmark" href="{{ route('journal.home') }}">{{ \App\Models\AuthorProfile::first()?->name ?? 'Your Name' }}<span>.</span></a>
        <p>Personal notes, shared with intention.</p>
        <span>© {{ date('Y') }}</span>
    </div>
</footer>
</body>
</html>
