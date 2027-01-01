@extends('layouts.app')
@section('title', $post->seo_title ?: $post->title)
@section('meta_description', $post->meta_description ?: ($post->excerpt ?? 'A private journal article.'))
@section('meta')
    @if($post->canonical_url)
        <link rel="canonical" href="{{ $post->canonical_url }}">
    @endif
    <meta property="og:title" content="{{ $post->og_title ?: $post->title }}">
    <meta property="og:description" content="{{ $post->og_description ?: ($post->excerpt ?? '') }}">
    @if($post->featured_image)
        <meta property="og:image" content="{{ \Illuminate\Support\Facades\Storage::disk($post->featured_image->disk)->url($post->featured_image->path) }}">
    @endif
@endsection
@section('content')
<article class="article">
    <header class="article-header">
        <div class="post-taxonomy">
            @if($post->category)
                <a class="tag" href="{{ route('journal.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a>
            @endif
            @foreach($post->tags as $tag)
                <a class="tag" href="{{ route('journal.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
            @endforeach
        </div>
        <h1>{{ $post->title }}</h1>
        @if($post->excerpt)
            <p class="article-excerpt">{{ $post->excerpt }}</p>
        @endif
        <div class="post-meta">
            <span>{{ $post->published_at?->format('F j, Y') }}</span>
            <span>{{ $post->reading_minutes }} min read</span>
            <span>{{ number_format($post->views_count) }} reads</span>
            @if($post->author)
                <span>By {{ $post->author->name }}</span>
            @endif
        </div>
    </header>
    @if($post->featured_image)
        <img class="article-image" src="{{ \Illuminate\Support\Facades\Storage::disk($post->featured_image->disk)->url($post->featured_image->path) }}" alt="{{ $post->featured_image->alt_text ?: $post->title }}">
    @endif
    <div class="article-body">{!! $post->rendered_body !!}</div>
    <footer class="article-footer">
        <p class="eyebrow">Share this thought</p>
        <a href="mailto:?subject={{ rawurlencode($post->title) }}&amp;body={{ rawurlencode(url()->current()) }}">Share by email</a>
        <span class="muted"> · </span>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode(url()->current()) }}" rel="noopener" target="_blank">Share on LinkedIn</a>
        <span class="muted"> · </span>
        <a href="https://twitter.com/intent/tweet?text={{ rawurlencode($post->title) }}&amp;url={{ rawurlencode(url()->current()) }}" rel="noopener" target="_blank">Share on X</a>
        <span class="muted"> · {{ $post->updated_at->format('M j, Y') }}</span>
    </footer>
</article>
@if($related->isNotEmpty())
    <section class="section">
        <div class="section-heading"><h2>Keep reading</h2></div>
        <div class="post-grid">
            @foreach($related as $relatedPost)
                @include('journal.partials.post-card', ['post' => $relatedPost])
            @endforeach
        </div>
    </section>
@endif
@endsection
