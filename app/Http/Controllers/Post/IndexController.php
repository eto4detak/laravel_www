<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Post;

class IndexController extends Controller
{
    public function __invoke()
    {
        $posts = Post::orderBy('id', 'desc')->get();

        return view('posts.index')->with('posts', $posts);
    }
    public function index()
    {
        $posts = Post::orderBy('id', 'desc')->get();

        return view('posts.index')->with('posts', $posts);
    }
    
 
}
