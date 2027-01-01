<nav class="admin-nav" aria-label="Admin navigation">
    <a @class(['current' => request()->routeIs('admin.index')]) href="{{ route('admin.index') }}">Overview</a>
    <a @class(['current' => request()->routeIs('admin.posts.*')]) href="{{ route('admin.posts.index') }}">Posts</a>
    <a @class(['current' => request()->routeIs('admin.categories.*') || request()->routeIs('admin.tags.*')]) href="{{ route('admin.categories.index') }}">Categories &amp; tags</a>
    <a @class(['current' => request()->routeIs('admin.users.*')]) href="{{ route('admin.users.index') }}">Members</a>
    <a @class(['current' => request()->routeIs('admin.activation-keys.*')]) href="{{ route('admin.activation-keys.index') }}">Activation keys</a>
    <a @class(['current' => request()->routeIs('admin.messages.*')]) href="{{ route('admin.messages.index') }}">Messages</a>
    <a @class(['current' => request()->routeIs('admin.author.*')]) href="{{ route('admin.author.edit') }}">Author profile</a>
</nav>
