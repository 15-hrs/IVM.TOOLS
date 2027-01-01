<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Str;

class PostPublishingService
{
    public function save(Post $post, array $data, int $authorId): Post
    {
        $slug = $data['slug'] ?? ($post->exists ? $post->slug : Str::slug($data['title']));
        if ($slug === '') {
            $slug = Str::slug($data['title']);
        }
        if (! $post->exists && Post::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(6));
        }

        $status = $data['status'];
        $publishedAt = match ($status) {
            'published' => $data['published_at'] ?? $post->published_at ?? now(),
            'scheduled' => $data['published_at'],
            default => null,
        };

        $post->fill([
            'created_by' => $post->created_by ?: $authorId,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'status' => $status,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'published_at' => $publishedAt,
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'canonical_url' => $data['canonical_url'] ?? null,
            'og_title' => $data['og_title'] ?? null,
            'og_description' => $data['og_description'] ?? null,
        ])->save();

        $tags = collect(preg_split('/[,|\r\n]+/', $data['tags'] ?? ''))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->unique(fn ($name) => mb_strtolower($name))
            ->map(fn ($name) => Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => Str::limit($name, 80, '')]
            )->id);
        $post->tags()->sync($tags);

        return $post;
    }
}
