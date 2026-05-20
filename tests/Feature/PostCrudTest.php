<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_post_via_form()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->withSession(['_token' => 'test_token']);

        $response = $this->post(route('post.store'), [
            '_token' => 'test_token',
            'title' => 'New Post Title',
            'body' => 'New Post Body',
        ]);

        $response->assertRedirect(route('post.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'New Post Title',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_update_post_via_form()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);
        $this->withSession(['_token' => 'test_token']);

        $response = $this->put(route('post.update', $post), [
            '_token' => 'test_token',
            'title' => 'Updated Title',
            'body' => 'Updated Body',
        ]);

        $response->assertRedirect(route('post.index'));
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_user_can_delete_post_via_form()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);
        $this->withSession(['_token' => 'test_token']);

        $response = $this->delete(route('post.destroy', $post), [
            '_token' => 'test_token',
        ]);

        $response->assertRedirect(route('post.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_edit_page_loads_with_post_data()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get(route('post.edit', $post));

        $response->assertStatus(200);
        $response->assertSee($post->title);
    }
}
