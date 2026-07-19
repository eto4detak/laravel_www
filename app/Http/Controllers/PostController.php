<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){

        //$posts = Post::all();
        //$posts = Post::find([1,2]);
        //$posts = Post::where('title', 'title3')->get();
        //$posts = Post::where('id', '>', '2')->get();
        //$posts = Post::inRandomorder()->limit(3)->get();
        $posts = Post::orderBy('id', 'desc')->get();
        return view('posts.index')->with('posts', $posts);
    }
}
