@extends('layouts.app')
@section('title', 'Thoughts')
@section('content')
<header class="page-heading">
    <p class="eyebrow">The journal</p>
    <h1>Thoughts &amp; notes</h1>
    <p>Essays, observations, and ideas gathered over time. Take what is useful and stay as long as you like.</p>
</header>
<form class="filters" action="{{ route('journal.index') }}" method="GET" role="search">
    <div class="field"><label for="q">Search writing</label><input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Title, idea, category, tag"></div>
    <div class="field"><label for="category">Category</label><select id="category" name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach</select></div>
    <div class="field"><label for="tag">Tag</label><select id="tag" name="tag"><option value="">All tags</option>@foreach($tags as $tag)<option value="{{ $tag->slug }}" @selected(request('tag') === $tag->slug)>{{ $tag->name }}</option>@endforeach</select></div>
    <button class="button" type="submit">Search</button>
    @if(request()->hasAny(['q', 'category', 'tag']))<a class="button button-secondary" href="{{ route('journal.index') }}">Clear</a>@endif
</form>
@if($posts->isNotEmpty())
    <div class="post-grid">
        @foreach($posts as $post)
            @include('journal.partials.post-card', ['post' => $post])
        @endforeach
    </div>
    {{ $posts->links('components.pagination') }}
@else
    <div class="empty-state"><h2>No writing found</h2><p>Try a different search or remove a filter.</p><a class="button button-secondary" href="{{ route('journal.index') }}">View all thoughts</a></div>
@endif
@endsection
