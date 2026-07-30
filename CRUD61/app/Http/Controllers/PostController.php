<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|min:3',
            'status' => 'required|in:draft,published',
        ]);

        $validatedData['slug'] = Str::slug($validatedData['title']) . '-' . time();
        $validatedData['published_at'] = $validatedData['status'] === 'published' ? now() : null;

        Post::create($validatedData);

        return redirect()->route('posts.index')->with('success', 'Post berhasil dibuat.');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|min:3',
            'status' => 'required|in:draft,published',
        ]);

        if ($post->title !== $validatedData['title']) {
            $validatedData['slug'] = Str::slug($validatedData['title']) . '-' . time();
        } 

        $validatedData['published_at'] = $validatedData['status'] === 'published' ? ($post->published_at ?? now()) : null;
        
        $post->update($validatedData);

        return redirect()->route('posts.index')->with('success', 'Post berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post berhasil dihapus.');
    }
}