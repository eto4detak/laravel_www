<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostTag;
use App\Models\Tag;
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

        // $post = Post::find(3);
        // dd($post->tags);

        // $tag = Tag::find(1);
        // dd($tag->posts);

        return view('posts.index')->with('posts', $posts);
    }

    public function create(){
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.create')->with('categories', $categories)->with('tags', $tags);
    }

    public function store(){
        $data = request()->validate([
            'title' => 'required|min:2|max:100',
            'anons' => ['required'],
            'text' => 'required',
            'category_id' => '',
            'tags' => '',
        ]);
        //dd($data);
        $post = new Post();
        $post->title = $data['title'];
        $post->anons = $data['anons'];
        $post->text = $data['text'];
        $post->category_id = $data['category_id'];
        $post->save();
        
        //связь многие ко многим посты и тэги
        foreach ($data['tags'] as $tag) {
            $postTag = PostTag::firstOrCreate(
                ['post_id' => $post->id, 'tag_id' => $tag], // По каким полям искать
            );
        }
        

        return redirect('posts');
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show')->with('post', $post);
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.edit')->with('post', $post)->with('categories', $categories)->with('tags', $tags);
    }

    public function update($id, Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:2|max:100',
            'anons' => ['required'],
            'text' => 'required',
            'category_id' => '',
            'tags' => '',
        ]);

        $post = Post::findOrFail($id);
        $post->title = $data['title'];
        $post->anons =  $data['anons'];
        $post->text =  $data['text'];
        $post->category_id =  $data['category_id'];
        $post->save();

        //связь многие ко многим посты и тэги. заменяет тэги на новые
        $post->tags()->sync($data['tags']);

        return redirect()->route('posts.one', $id);
    }

    public function delete($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('posts');
    }
}
