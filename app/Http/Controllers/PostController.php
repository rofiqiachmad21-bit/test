<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(Post $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $post->load([
            'comments' => function ($query) {
                $query->latest();
            },
            'category',
            'user'
        ]);

        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function storeComment(Request $request, Post $post)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->comments()->create([
            'name' => $request->name,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment added successfully.');
    }
}
