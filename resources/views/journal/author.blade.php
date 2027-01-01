@extends('layouts.app')
@section('title', $profile?->name ?? 'Author')
@section('content')
<header class="page-heading">
    <p class="eyebrow">Author</p>
    <h1>{{ $profile?->name ?? 'Your Name' }}</h1>
    <p>{{ $profile?->headline ?? 'Writer, maker, observer.' }}</p>
</header>
<div class="author-block">
    <div class="author-monogram" aria-hidden="true">{{ mb_substr($profile?->name ?? 'Y', 0, 1) }}</div>
    <div>
        <p class="eyebrow">A short biography</p>
        <p>{{ $profile?->biography ?: 'Add a short biography in the admin area.' }}</p>
        @if($profile?->website)<a class="text-link" href="{{ $profile->website }}" rel="me noopener" target="_blank">Personal website →</a>@endif
        @if($profile?->social_links)<div class="tag-list">@foreach($profile->social_links as $label => $url)<a class="tag" href="{{ $url }}" rel="me noopener" target="_blank">{{ is_string($label) ? ucfirst($label) : 'Social profile' }}</a>@endforeach</div>@endif
    </div>
</div>
<section class="section">
    <div class="section-heading"><h2>Writing by {{ $profile?->name ?? 'the author' }}</h2></div>
    @if($posts->isNotEmpty())
        <div class="post-grid">@foreach($posts as $post)@include('journal.partials.post-card', ['post' => $post])@endforeach</div>
        {{ $posts->links('components.pagination') }}
    @else
        <div class="empty-state">No published writing yet.</div>
    @endif
</section>
@endsection
