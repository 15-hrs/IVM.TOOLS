@extends('layouts.app')
@section('title', 'Categories and tags')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Organization</p><h1>Categories &amp; tags</h1>
        <div class="form-grid">
            <form class="admin-form" method="POST" action="{{ route('admin.categories.store') }}">@csrf
                <h2>New category</h2><div class="field"><label for="name">Name</label><input id="name" name="name" required maxlength="80"></div>
                <div class="field"><label for="description">Description</label><textarea id="description" name="description" maxlength="500" style="min-height:90px"></textarea></div><button class="button" type="submit">Add category</button>
            </form>
            <form class="admin-form" method="POST" action="{{ route('admin.tags.store') }}">@csrf
                <h2>New tag</h2><div class="field"><label for="tag_name">Name</label><input id="tag_name" name="name" required maxlength="80"></div><button class="button" type="submit">Add tag</button>
            </form>
        </div>
        <div class="section"><h2>Categories</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Posts</th><th></th></tr></thead><tbody>
            @forelse($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->posts_count }}</td><td><form method="POST" action="{{ route('admin.categories.delete', $category) }}">@csrf @method('DELETE')<button class="button button-danger button-small" type="submit">Delete</button></form></td></tr>@empty<tr><td colspan="3">No categories.</td></tr>@endforelse
        </tbody></table></div></div>
        <div class="section"><h2>Tags</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Posts</th><th></th></tr></thead><tbody>
            @forelse($tags as $tag)<tr><td>{{ $tag->name }}</td><td>{{ $tag->posts_count }}</td><td><form method="POST" action="{{ route('admin.tags.delete', $tag) }}">@csrf @method('DELETE')<button class="button button-danger button-small" type="submit">Delete</button></form></td></tr>@empty<tr><td colspan="3">No tags.</td></tr>@endforelse
        </tbody></table></div></div>
    </section>
</div>
@endsection
