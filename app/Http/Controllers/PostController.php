<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index() {
        return Post::with('user:id,name')->latest()->paginate(20);
    }

    public function store(PostStoreRequest $req) {
        $this->authorize('create', Post::class);

        /** @var \App\Models\User $user */
        $user = auth('api')->user();
        $data = $req->validated();

        if ($req->hasFile('image')) {
            $data['image_path'] = $req->file('image')->store('posts', 'public');
        }
        $post = $user->posts()->create($data);
        return response()->json($post->load('user:id,name'), 201);
    }

    public function show(\App\Models\Post $post)
    {
        $post->load(['user:id,name,email,role']);

        return response()->json([
            'id'          => $post->id,
            'title'       => $post->title,
            'description' => $post->description,
            'image_url'   => $post->image_url,
            'imagePath'   => $post->image_url,
            'user'        => [
                'id'    => $post->user->id,
                'name'  => $post->user->name,
                'email' => $post->user->email,
                'role'  => $post->user->role,
            ],
            'created_at'  => $post->created_at,
            'updated_at'  => $post->updated_at,
        ]);
    }

    public function update(PostUpdateRequest $req, Post $post) {
        $this->authorize('update', $post);

        $data = $req->validated();
        if ($req->hasFile('image')) {
            $new = $req->file('image')->store('posts', 'public');
            if ($post->image_path) Storage::disk('public')->delete($post->image_path);
            $data['image_path'] = $new;
        }
        $post->update($data);
        return $post->load('user:id,name');
    }

    public function destroy(Post $post) {
        $this->authorize('delete', $post);
        if ($post->image_path) Storage::disk('public')->delete($post->image_path);
        $post->delete();
        return response()->noContent();
    }
}
