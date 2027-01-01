<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\AuthorProfile;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function home()
    {
        $profile = AuthorProfile::first();
        $featured = Post::visible()->where('is_featured', true)
            ->with(['category', 'tags', 'media'])->latest('published_at')->take(3)->get();
        $latest = Post::visible()->with(['category', 'tags', 'media'])
            ->latest('published_at')->take(5)->get();

        return view('journal.home', compact('profile', 'featured', 'latest'));
    }

    public function index(Request $request)
    {
        $posts = Post::visible()->with(['category', 'tags', 'media'])->withCount('media');
        $posts->search($request->string('q')->trim()->value());

        if ($request->filled('category')) {
            $posts->whereHas('category', fn ($query) => $query->where('slug', $request->input('category')));
        }
        if ($request->filled('tag')) {
            $posts->whereHas('tags', fn ($query) => $query->where('slug', $request->input('tag')));
        }

        $posts = $posts->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::withCount(['posts' => fn ($query) => $query->visible()])->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('journal.index', compact('posts', 'categories', 'tags'));
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post);
        $post->load(['author', 'category', 'tags', 'media']);
        $post->increment('views_count');

        $related = collect();
        if ($post->category_id || $post->tags->isNotEmpty()) {
            $relatedQuery = Post::visible()->where('id', '!=', $post->id);
            $relatedQuery->where(function ($query) use ($post) {
                if ($post->category_id) {
                    $query->where('category_id', $post->category_id);
                }
                if ($post->tags->isNotEmpty()) {
                    $method = $post->category_id ? 'orWhereHas' : 'whereHas';
                    $query->{$method}('tags', fn ($tags) => $tags->whereIn('tags.id', $post->tags->modelKeys()));
                }
            });
            $related = $relatedQuery->with(['category', 'tags', 'media'])
                ->latest('published_at')->take(3)->get();
        }

        return view('journal.show', compact('post', 'related'));
    }

    public function about()
    {
        return view('journal.about', ['profile' => AuthorProfile::first()]);
    }

    public function author()
    {
        return view('journal.author', [
            'profile' => AuthorProfile::first(),
            'posts' => Post::visible()->with(['category', 'media'])->latest('published_at')->paginate(8),
        ]);
    }

    public function contact()
    {
        return view('journal.contact');
    }

    public function sendContact(ContactMessageRequest $request)
    {
        ContactMessage::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Your note is on its way. Thanks for writing.');
    }
}
