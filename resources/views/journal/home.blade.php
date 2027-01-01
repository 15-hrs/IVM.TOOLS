@extends('layouts.app')
@section('title', 'Home')
@section('content')
<section class="hero">
    <div>
        <p class="eyebrow">A private journal, shared with intention</p>
        <h1>{{ $profile?->headline ?? 'Thoughts, ideas, and things worth keeping.' }}</h1>
        <p class="hero-copy">{{ $profile?->biography ? \Illuminate\Support\Str::limit($profile->biography, 240) : 'A personal collection of notes on work, attention, and the everyday.' }}</p>
        <a class="text-link" href="{{ route('journal.about') }}">A little about this journal <span aria-hidden="true">→</span></a>
    </div>
    <aside class="hero-aside">
        <p class="eyebrow">Welcome</p>
        <strong>Good writing starts with noticing.</strong>
        <p>This is a quiet place for essays, ideas, and unfinished thoughts. Browse the latest entries or find a topic that stays with you.</p>
    </aside>
</section>
<section class="section">
    <div class="section-heading"><h2>Featured thoughts</h2><a class="text-link" href="{{ route('journal.index') }}">All writing →</a></div>
    @if($featured->isNotEmpty())
        <div class="post-grid">
            @foreach($featured as $post)
                @include('journal.partials.post-card', ['post' => $post])
            @endforeach
        </div>
    @else
        <div class="empty-state">No featured writing yet.</div>
    @endif
</section>
<section class="section">
    <div class="section-heading"><h2>Recently written</h2><a class="text-link" href="{{ route('journal.index') }}">Explore the archive →</a></div>
    @if($latest->isNotEmpty())
        <div class="post-grid">
            @foreach($latest as $post)
                @include('journal.partials.post-card', ['post' => $post])
            @endforeach
        </div>
    @else
        <div class="empty-state">New writing will appear here.</div>
    @endif
</section>
@endsection
