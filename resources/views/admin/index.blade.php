@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Site administration</p><h1>Overview</h1>
        <div class="stats-grid">
            <div class="stat-card"><span>All posts</span><strong>{{ $counts['posts'] }}</strong></div>
            <div class="stat-card"><span>Drafts &amp; scheduled</span><strong>{{ $counts['drafts'] }}</strong></div>
            <div class="stat-card"><span>Members</span><strong>{{ $counts['users'] }}</strong></div>
            <div class="stat-card"><span>Unread messages</span><strong>{{ $counts['messages'] }}</strong></div>
        </div>
        <div class="section-heading"><h2>Recent posts</h2><a class="text-link" href="{{ route('admin.posts.index') }}">Manage posts →</a></div>
        @if($recentPosts->isNotEmpty())
            <div class="table-wrap"><table><thead><tr><th>Title</th><th>Status</th><th>Updated</th><th></th></tr></thead><tbody>
                @foreach($recentPosts as $post)<tr><td>{{ $post->title }}</td><td>{{ ucfirst($post->status) }}</td><td>{{ $post->updated_at->format('M j, Y') }}</td><td><a href="{{ route('admin.posts.edit', $post) }}">Edit</a></td></tr>@endforeach
            </tbody></table></div>
        @else
            <div class="empty-state">No posts yet. <a href="{{ route('admin.posts.create') }}">Write your first post.</a></div>
        @endif
    </section>
</div>
@endsection
