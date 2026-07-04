<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Hero;


class Homecontroller extends Controller
{
    public function index(Request $request)
    {

         $posts = Post::where('title', 'like', '%' . $request->search . '%')
            ->orWhere('tag', 'like', '%' . $request->search . '%')
            ->latest()
            ->paginate(8);

        $heroes = Hero::latest()->get();

        return view('home', compact('posts', 'heroes'));
    }
    //

        public function show(Post $post)
     {
        return view('readall.show', compact('post'));
        //
    }

}
