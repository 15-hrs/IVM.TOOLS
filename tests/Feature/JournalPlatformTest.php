<?php

namespace Tests\Feature;

use App\Models\ActivationKey;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\ActivationKeyService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class JournalPlatformTest extends TestCase
{
    use RefreshDatabase;

    private function activeUser(array $attributes = []): User
    {
        return User::factory()->create(['is_active' => true, ...$attributes]);
    }

    private function adminUser(array $attributes = []): User
    {
        return $this->activeUser(['role' => 'admin', ...$attributes]);
    }

    private function createKey(User $creator, array $attributes = []): ActivationKey
    {
        return app(ActivationKeyService::class)->create(
            $creator,
            $attributes['key'] ?? null,
            $attributes['label'] ?? null,
            $attributes['usage_limit'] ?? null,
            $attributes['expires_at'] ?? null
        )['activationKey'];
    }

    public function test_registration_requires_activation_before_private_pages_open(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Jamie Reader',
            'email' => 'jamie@example.test',
            'password' => 'secure123',
            'password_confirmation' => 'secure123',
        ])->assertRedirect(route('activation.show'));

        $this->assertAuthenticated();
        $this->get(route('journal.home'))->assertRedirect(route('activation.show'));

        $this->seed();
        $this->post(route('activation.store'), ['activation_key' => 'one-two-three-four'])
            ->assertRedirect(route('journal.home'));
        $this->assertDatabaseHas('users', ['email' => 'jamie@example.test', 'is_active' => true]);
        $this->get(route('journal.home'))->assertOk();
    }

    public function test_registration_password_requires_six_characters_and_three_digits(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Short Password',
            'email' => 'short@example.test',
            'password' => 'a123',
            'password_confirmation' => 'a123',
        ])->assertSessionHasErrors('password');

        $this->post(route('register.store'), [
            'name' => 'Few Digits',
            'email' => 'digits@example.test',
            'password' => 'abcde12',
            'password_confirmation' => 'abcde12',
        ])->assertSessionHasErrors('password');
    }

    public function test_guest_and_inactive_member_cannot_read_private_journal(): void
    {
        $this->get(route('journal.home'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('journal.index'))
            ->assertRedirect(route('activation.show'));

        $owner = $this->activeUser();
        $privatePost = Post::factory()->create([
            'created_by' => $owner->id,
            'status' => 'private',
            'published_at' => null,
        ]);
        $reader = $this->activeUser();
        $this->actingAs($reader)->get(route('journal.show', $privatePost))->assertForbidden();
        $this->actingAs($owner)->get(route('journal.show', $privatePost))->assertOk();
    }

    public function test_member_can_sign_in_sign_out_and_request_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->get(route('login'))->assertOk()->assertSee('Sign in');
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('activation.show'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()->assertSessionHas('success');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_invalid_expired_and_revoked_activation_keys_are_rejected(): void
    {
        $admin = $this->adminUser();
        $service = app(ActivationKeyService::class);
        $expired = $service->create($admin, 'expired-invitation-1', null, null, now()->subDay());
        $revoked = $service->create($admin, 'revoked-invitation-1', null, null, null);
        $revoked['activationKey']->update(['revoked_at' => now()]);

        $user = User::factory()->create();
        $this->actingAs($user)->post(route('activation.store'), ['activation_key' => 'not-a-valid-key'])
            ->assertSessionHasErrors('activation_key');
        $this->post(route('activation.store'), ['activation_key' => $expired['plainKey']])
            ->assertSessionHasErrors('activation_key');
        $this->post(route('activation.store'), ['activation_key' => $revoked['plainKey']])
            ->assertSessionHasErrors('activation_key');

        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_activation_key_usage_limit_is_enforced_and_plain_key_is_hashed(): void
    {
        $admin = $this->adminUser();
        $created = app(ActivationKeyService::class)->create($admin, 'a-private-invite-key', null, 1, null);
        $key = $created['activationKey'];
        $this->assertTrue(Hash::check('a-private-invite-key', $key->key_hash));

        $first = User::factory()->create();
        $second = User::factory()->create();
        $this->actingAs($first)->post(route('activation.store'), ['activation_key' => $created['plainKey']])
            ->assertRedirect(route('journal.home'));
        $this->actingAs($second)->post(route('activation.store'), ['activation_key' => $created['plainKey']])
            ->assertSessionHasErrors('activation_key');
        $this->assertFalse($second->fresh()->is_active);
    }

    public function test_admin_can_publish_post_and_active_member_can_search_it(): void
    {
        $admin = $this->adminUser();
        $category = Category::factory()->create(['name' => 'Notes', 'slug' => 'notes']);

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'A considered beginning',
            'body' => 'A thought worth keeping for later.',
            'category_id' => $category->id,
            'tags' => 'reflection, writing',
            'status' => 'published',
        ])->assertRedirect();

        $post = Post::where('slug', 'a-considered-beginning')->firstOrFail();
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'status' => 'published']);

        $reader = $this->activeUser();
        $this->actingAs($reader)->get(route('journal.index', ['q' => 'considered']))
            ->assertOk()->assertSee('A considered beginning');
        $this->get(route('journal.index', ['q' => 'worth keeping']))
            ->assertOk()->assertSee('A considered beginning');
        $this->get(route('journal.index', ['category' => 'notes']))
            ->assertOk()->assertSee('A considered beginning');
        $this->get(route('journal.index', ['tag' => 'reflection']))
            ->assertOk()->assertSee('A considered beginning');
        $this->get(route('journal.show', $post))->assertOk()->assertSee('A thought worth keeping for later.');
    }

    public function test_contact_form_stores_validated_message(): void
    {
        $user = $this->activeUser();

        $this->actingAs($user)->post(route('journal.contact.store'), [
            'name' => 'Jamie Reader',
            'email' => 'jamie@example.test',
            'subject' => 'A kind note',
            'message' => 'I wanted to share a thoughtful response.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'user_id' => $user->id,
            'subject' => 'A kind note',
            'status' => 'unread',
        ]);
    }

    public function test_admin_routes_reject_regular_members_and_prevent_self_deactivation(): void
    {
        $member = $this->activeUser();
        $this->actingAs($member)->get(route('admin.index'))->assertForbidden();

        $admin = $this->adminUser();
        $this->actingAs($admin)->patch(route('admin.users.update', $admin), [
            'role' => 'admin',
            'is_active' => false,
        ])->assertSessionHasErrors('is_active');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_can_create_and_revoke_one_time_activation_key(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('admin.activation-keys.store'), [
            'key' => 'admin-invitation-99',
            'label' => 'New readers',
            'usage_limit' => 3,
        ])->assertRedirect(route('admin.activation-keys.index'))
            ->assertSessionHas('new_activation_key', 'admin-invitation-99');

        $key = ActivationKey::firstOrFail();
        $this->assertFalse(Hash::check('wrong-key', $key->key_hash));
        $this->get(route('admin.activation-keys.index'))->assertOk()->assertSee('admin-invitation-99');

        $this->patch(route('admin.activation-keys.revoke', $key))
            ->assertRedirect()->assertSessionHas('success');
        $this->assertNotNull($key->fresh()->revoked_at);
    }

    public function test_admin_pages_render_and_author_can_update_profile(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin);

        foreach ([
            'admin.index',
            'admin.posts.index',
            'admin.posts.create',
            'admin.categories.index',
            'admin.users.index',
            'admin.activation-keys.index',
            'admin.messages.index',
            'admin.author.edit',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->put(route('admin.author.update'), [
            'name' => 'Jamie Reader',
            'headline' => 'Notes on thoughtful work.',
            'biography' => 'A short author biography.',
            'website' => 'https://example.test',
            'social_links' => ['Instagram' => 'https://example.test/social'],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('author_profiles', [
            'name' => 'Jamie Reader',
            'headline' => 'Notes on thoughtful work.',
        ]);
    }
}
