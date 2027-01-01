<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePostRequest;
use App\Models\Category;
use App\Models\Media;
use App\Models\Post;
use App\Services\PostPublishingService;
use Illuminate\Support\Facades\Storage;

class AdminPostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', [
            'posts' => Post::with(['category', 'author'])->withCount('media')->latest('updated_at')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(SavePostRequest $request, PostPublishingService $publishing)
    {
        $post = $publishing->save(new Post, $request->validated(), $request->user()->id);
        $this->saveImage($request, $post);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Post saved.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', [
            'post' => $post->load(['tags', 'media']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(SavePostRequest $request, Post $post, PostPublishingService $publishing)
    {
        $publishing->save($post, $request->validated(), $request->user()->id);
        $this->saveImage($request, $post);

        return back()->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        foreach ($post->media as $media) {
            Storage::disk($media->disk)->delete($media->path);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted.');
    }

    private function saveImage(SavePostRequest $request, Post $post): void
    {
        if (! $request->hasFile('featured_image')) {
            $post->media()->where('collection', 'featured')
                ->first()?->update(['alt_text' => $request->input('featured_image_alt')]);

            return;
        }

        $file = $request->file('featured_image');
        $path = $file->store('journal', 'public');
        $existing = $post->media()->where('collection', 'featured')->first();

        if ($existing) {
            Storage::disk($existing->disk)->delete($existing->path);
            $existing->update([
                'disk' => 'public',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'size' => $file->getSize(),
                'alt_text' => $request->input('featured_image_alt'),
            ]);

            return;
        }

        Media::create([
            'post_id' => $post->id,
            'uploaded_by' => $request->user()->id,
            'collection' => 'featured',
            'disk' => 'public',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
            'alt_text' => $request->input('featured_image_alt'),
        ]);
    }
}
