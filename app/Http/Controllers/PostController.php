<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $posts = Post::where('title', 'like', '%' . $request->search . '%')
            ->orWhere('tag', 'like', '%' . $request->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('backend.posts.index', compact('posts'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.posts.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'tag' => 'required|min:3|max:100',
            'content' => 'required|min:10',
        ],
        [
            'title.required' => 'The title field is required.',
            'tag.required' => 'The tag field is required.',
            'content.required' => 'The content can not be empty.',
        ]);
        Post::create($request->only([
            'title',
            'tag',
            'content'
        ]));

        return redirect()->route('posts.index')
        ->with('success', 'Post Created Successfully.');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('backend.posts.show', compact('post'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('backend.posts.edit', compact('post'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'tag' => 'required|min:3|max:100',
            'content' => 'required|min:10',
        ]);
        $post->update([
            'title' => $request->title,
            'tag' => $request->tag,
            'content' => $request->content,
        ]);

        return redirect()->route('posts.index')
        ->with('success', 'Post Updated Successfully.');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')
        ->with('success', 'Post Deleted Successfully.');;
        //
    }
}
