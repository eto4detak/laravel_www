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

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show')->with('post', $post);
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit')->with('post', $post);
    }

    public function update($id, Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:2|max:100',
            'anons' => ['required'],
            'text' => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->title = $data['title'];
        $post->anons =  $data['anons'];
        $post->text =  $data['text'];
        $post->save();

        return redirect()->route('posts.one', $id);
    }

    public function delete($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('posts');
    }
}
