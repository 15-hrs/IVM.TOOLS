@extends('layouts.app')
@section('title', 'Manage posts')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Publishing</p>
        <div class="section-heading"><h1>Posts</h1><a class="button" href="{{ route('admin.posts.create') }}">Write a post</a></div>
        @if($posts->isNotEmpty())
            <div class="table-wrap"><table><thead><tr><th>Title</th><th>Status</th><th>Category</th><th>Updated</th><th>Actions</th></tr></thead><tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td><td>{{ ucfirst($post->status) }}</td><td>{{ $post->category?->name ?? '—' }}</td><td>{{ $post->updated_at->format('M j, Y') }}</td>
                        <td><div class="table-actions"><a class="button button-secondary button-small" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')<button class="button button-danger button-small" type="submit">Delete</button></form></div></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            {{ $posts->links('components.pagination') }}
        @else
            <div class="empty-state">Your post list is empty. <a href="{{ route('admin.posts.create') }}">Create a post.</a></div>
        @endif
    </section>
</div>
@endsection
