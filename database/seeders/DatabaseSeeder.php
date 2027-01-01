<?php

namespace Database\Seeders;

use App\Models\ActivationKey;
use App\Models\AuthorProfile;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::firstOrCreate(
            ['email' => 'journal-author@example.test'],
            [
                'name' => 'Journal Author',
                'password' => Str::random(48),
                'role' => 'admin',
                'is_active' => true,
                'bio' => 'A sample author account. Promote your own account to admin from the command line.',
            ]
        );

        AuthorProfile::firstOrCreate(['id' => 1], [
            'name' => 'Your Name',
            'headline' => 'Notes on work, attention, and the things worth keeping.',
            'biography' => 'This is a placeholder biography. Replace it with your own story from the admin area.',
            'social_links' => [],
        ]);

        $categories = collect([
            ['name' => 'Notes', 'description' => 'Short thoughts and observations.'],
            ['name' => 'Work', 'description' => 'Ideas about making, collaboration, and craft.'],
            ['name' => 'Life', 'description' => 'Personal essays and things learned along the way.'],
        ])->mapWithKeys(function (array $data) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [...$data, 'slug' => Str::slug($data['name'])]
            );

            return [$category->name => $category];
        });

        $samplePosts = [
            [
                'title' => 'A small place to think',
                'slug' => 'a-small-place-to-think',
                'excerpt' => 'Why keeping a quiet space for unfinished thoughts can change the way a week feels.',
                'body' => "# A small place to think\n\nMost ideas do not arrive fully formed. They show up as a sentence on a walk, a question after a meeting, or a note in the margin.\n\nThis journal is a place to let those thoughts stay a little longer. The writing here is sample content for the site—replace it with your own words whenever you are ready.",
                'category' => 'Notes',
                'tags' => ['journaling', 'attention'],
                'featured' => true,
                'days_ago' => 2,
            ],
            [
                'title' => 'The useful work of paying attention',
                'slug' => 'the-useful-work-of-paying-attention',
                'excerpt' => 'A placeholder reflection on noticing what deserves our time before adding more to the list.',
                'body' => "Attention is a finite material. The shape of a day depends less on how many things fit into it and more on what we choose to notice.\n\nThis is placeholder writing intended to show the article layout, reading time, categories, and related-post features. Replace it with an essay of your own.",
                'category' => 'Work',
                'tags' => ['craft', 'attention'],
                'featured' => true,
                'days_ago' => 9,
            ],
            [
                'title' => 'Notes from an ordinary Tuesday',
                'slug' => 'notes-from-an-ordinary-tuesday',
                'excerpt' => 'A few modest observations about routine, beginnings, and leaving room for surprise.',
                'body' => "An ordinary day can hold more than it announces. A conversation changes direction. A familiar street looks different in softer light.\n\nThese sample notes are here to make the private journal feel lived in while you prepare your own first post.",
                'category' => 'Life',
                'tags' => ['notes', 'everyday'],
                'featured' => false,
                'days_ago' => 16,
            ],
        ];

        foreach ($samplePosts as $data) {
            $category = $categories->get($data['category']);
            $post = Post::firstOrCreate(['slug' => $data['slug']], [
                'created_by' => $author->id,
                'category_id' => $category->id,
                'title' => $data['title'],
                'excerpt' => $data['excerpt'],
                'body' => $data['body'],
                'status' => 'published',
                'is_featured' => $data['featured'],
                'published_at' => now()->subDays($data['days_ago']),
            ]);

            $tagIds = collect($data['tags'])->map(function (string $name) {
                return Tag::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                )->id;
            });
            $post->tags()->syncWithoutDetaching($tagIds);
        }

        $defaultKey = 'one-two-three-four';
        $normalized = mb_strtolower(trim($defaultKey));
        $digest = hash_hmac('sha256', $normalized, (string) config('app.key'));
        ActivationKey::firstOrCreate(
            ['lookup_digest' => $digest],
            [
                'created_by' => $author->id,
                'key_hash' => Hash::make($normalized),
                'label' => 'Default invitation key',
            ]
        );
    }
}
