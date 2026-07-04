<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class ReadallController extends Controller
{
    public function show(Post $post)
    {
        return view('frontend.readall.show', compact('post'));
    }

}
