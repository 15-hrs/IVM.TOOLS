@extends('layouts.app')
@section('title', $post->exists ? 'Edit post' : 'Write a post')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Publishing</p><h1>{{ $post->exists ? 'Edit post' : 'Write a post' }}</h1>
        <form class="admin-form" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
            @csrf @if($post->exists) @method('PUT') @endif
            <div class="field"><label for="title">Title</label><input id="title" name="title" value="{{ old('title', $post->title) }}" required maxlength="180"></div>
            <div class="field"><label for="slug">URL slug <span class="muted">(optional)</span></label><input id="slug" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="200"></div>
            <div class="field"><label for="excerpt">Short introduction</label><textarea id="excerpt" name="excerpt" maxlength="500" style="min-height:90px">{{ old('excerpt', $post->excerpt) }}</textarea></div>
            <div class="field"><label for="body">Article <span class="muted">Markdown supported</span></label><textarea id="body" name="body" required maxlength="100000" style="min-height:360px">{{ old('body', $post->body) }}</textarea></div>
            <div class="form-grid">
                <div class="field"><label for="category_id">Category</label><select id="category_id" name="category_id"><option value="">No category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="field"><label for="tags">Tags</label><input id="tags" name="tags" value="{{ old('tags', $post->tags->pluck('name')->implode(', ')) }}" placeholder="Separate with commas"></div>
                <div class="field"><label for="status">Status</label><select id="status" name="status" required>@foreach(['draft', 'published', 'scheduled', 'private', 'archived'] as $status)<option value="{{ $status }}" @selected(old('status', $post->status ?: 'draft') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
                <div class="field"><label for="published_at">Publication date</label><input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"></div>
            </div>
            <label class="check-row"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured))> Feature this post on the homepage</label>
            <div class="form-grid">
                <div class="field"><label for="featured_image">Featured image</label><input id="featured_image" type="file" name="featured_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">@if($post->featured_image)<span class="muted">Current image: {{ $post->featured_image->original_name }}</span>@endif</div>
                <div class="field"><label for="featured_image_alt">Image description (alt text)</label><input id="featured_image_alt" name="featured_image_alt" value="{{ old('featured_image_alt', $post->featured_image?->alt_text) }}" maxlength="180"></div>
            </div>
            <details><summary>Search and social metadata</summary><div class="form-stack">
                <div class="field"><label for="seo_title">SEO title</label><input id="seo_title" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}" maxlength="180"></div>
                <div class="field"><label for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" maxlength="320" style="min-height:80px">{{ old('meta_description', $post->meta_description) }}</textarea></div>
                <div class="field"><label for="canonical_url">Canonical URL</label><input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url', $post->canonical_url) }}" maxlength="2048"></div>
                <div class="field"><label for="og_title">Open Graph title</label><input id="og_title" name="og_title" value="{{ old('og_title', $post->og_title) }}" maxlength="180"></div>
                <div class="field"><label for="og_description">Open Graph description</label><textarea id="og_description" name="og_description" maxlength="320" style="min-height:80px">{{ old('og_description', $post->og_description) }}</textarea></div>
            </div></details>
            <div class="form-actions"><button class="button" type="submit">Save post</button><a class="button button-secondary" href="{{ route('admin.posts.index') }}">Back to posts</a></div>
        </form>
    </section>
</div>
@endsection
