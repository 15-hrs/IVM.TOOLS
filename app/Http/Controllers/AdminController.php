<?php

namespace App\Http\Controllers;

use App\Models\AuthorProfile;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Services\ActivationKeyService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'counts' => [
                'posts' => Post::count(),
                'drafts' => Post::whereIn('status', ['draft', 'scheduled'])->count(),
                'users' => User::count(),
                'messages' => ContactMessage::where('status', 'unread')->count(),
            ],
            'recentPosts' => Post::with('author')->latest('updated_at')->take(6)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }

    public function categories()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('posts')->orderBy('name')->get(),
            'tags' => Tag::withCount('posts')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $slug = Str::slug($data['name']);
        if (Category::where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'A category with a similar name already exists.'])->withInput();
        }

        Category::create(['name' => $data['name'], 'slug' => $slug, 'description' => $data['description'] ?? null]);

        return back()->with('success', 'Category created.');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Category removed. Existing posts are kept.');
    }

    public function storeTag(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80', 'unique:tags,name']]);
        $slug = Str::slug($data['name']);
        if (Tag::where('slug', $slug)->exists()) {
            return back()->withErrors(['tag_name' => 'A tag with a similar name already exists.'])->withInput();
        }
        Tag::create(['name' => $data['name'], 'slug' => $slug]);

        return back()->with('success', 'Tag created.');
    }

    public function deleteTag(Tag $tag)
    {
        $tag->delete();

        return back()->with('success', 'Tag removed from the journal.');
    }

    public function users()
    {
        return view('admin.users', [
            'users' => User::withCount('activations')->latest()->paginate(15),
        ]);
    }

    public function updateUser(Request $request, User $user, ActivationKeyService $activation)
    {
        $data = $request->validate([
            'role' => ['required', 'in:user,admin'],
            'is_active' => ['required', 'boolean'],
        ]);
        if ($user->is($request->user()) && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'You cannot remove your own administrator access.']);
        }
        if ($user->is($request->user()) && ! (bool) $data['is_active']) {
            return back()->withErrors(['is_active' => 'You cannot deactivate your own account.']);
        }

        $user->update(['role' => $data['role']]);
        if ((bool) $data['is_active'] && ! $user->is_active) {
            $activation->manuallyActivate($user, $request->user());
        } elseif (! (bool) $data['is_active'] && $user->is_active) {
            $activation->deactivate($user);
        }

        return back()->with('success', 'Member access updated.');
    }

    public function messages()
    {
        return view('admin.messages', ['messages' => ContactMessage::with('user')->latest()->paginate(15)]);
    }

    public function updateMessage(Request $request, ContactMessage $message)
    {
        $data = $request->validate(['status' => ['required', 'in:unread,read,archived']]);
        $message->update($data);

        return back()->with('success', 'Message status updated.');
    }

    public function authorProfile()
    {
        return view('admin.author', ['profile' => AuthorProfile::firstOrCreate(['id' => 1], ['name' => 'Your Name'])]);
    }

    public function updateAuthorProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:180'],
            'biography' => ['nullable', 'string', 'max:5000'],
            'website' => ['nullable', 'url:http,https', 'max:2048'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url:http,https', 'max:2048'],
        ]);
        $profile = AuthorProfile::firstOrCreate(['id' => 1], ['name' => $data['name']]);
        $profile->update([
            'name' => $data['name'],
            'headline' => $data['headline'] ?? null,
            'biography' => $data['biography'] ?? null,
            'website' => $data['website'] ?? null,
            'social_links' => array_filter($data['social_links'] ?? []),
        ]);

        return back()->with('success', 'Author profile updated.');
    }
}
