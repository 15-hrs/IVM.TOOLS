@extends('layouts.app')
@section('title', 'About')
@section('content')
<article class="article">
    <header class="page-heading">
        <p class="eyebrow">A note from {{ $profile?->name ?? 'Your Name' }}</p>
        <h1>About this journal</h1>
        <p>{{ $profile?->headline ?? 'A small space for considered writing.' }}</p>
    </header>
    <div class="prose">
        @if($profile?->biography)
            {!! nl2br(e($profile->biography)) !!}
        @else
            <p>This is a personal journal for thoughts, ideas, opinions, notes, and written articles. It is intentionally private: readers need an account and an invitation key before entering.</p>
            <p>Replace this introduction with your own story from the author profile in the admin area.</p>
        @endif
    </div>
    <div class="author-block">
        <div class="author-monogram" aria-hidden="true">{{ mb_substr($profile?->name ?? 'Y', 0, 1) }}</div>
        <div><p class="eyebrow">The author</p><h3>{{ $profile?->name ?? 'Your Name' }}</h3><p>{{ $profile?->headline ?? 'Writer, maker, observer.' }}</p><a class="text-link" href="{{ route('journal.author') }}">Read the author profile →</a></div>
    </div>
</article>
@endsection
