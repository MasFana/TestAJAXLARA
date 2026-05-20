<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of all posts for the home feed.
     */
    public function feed(): View
    {
        $posts = Post::with('user')->latest()->get();
        return view('home', compact('posts'));
    }

    /**
     * Display a listing of the authenticated user's posts.
     */
    public function index(): View
    {
        $posts = Auth::user()->posts()->latest()->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Auth::user()->posts()->create($request->validated());

        return response()->json([
            'message' => 'Post created.',
            'post' => $post
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        $post->load('user');
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): JsonResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);

        return response()->json($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);

        $post->update($request->validated());

        return response()->json([
            'message' => 'Post updated.',
            'post' => $post
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): JsonResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);

        $post->delete();

        return response()->json([
            'message' => 'Post deleted.'
        ]);
    }
}
