<article class="post-card">
    <div class="post-meta">
        @if($post->category)<span>{{ $post->category->name }}</span>@endif
        <span>{{ $post->published_at?->format('M j, Y') }}</span>
    </div>
    <h3><a href="{{ route('journal.show', $post) }}">{{ $post->title }}</a></h3>
    <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 140) }}</p>
    <div class="post-meta"><span>{{ $post->reading_minutes }} min read</span><span>{{ number_format($post->views_count) }} reads</span></div>
    @if($post->tags->isNotEmpty())
        <div class="tag-list">@foreach($post->tags->take(3) as $tag)<a class="tag" href="{{ route('journal.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>@endforeach</div>
    @endif
</article>
