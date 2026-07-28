<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(){

        //$posts = Post::all();
        //$posts = Post::find([1,2]);
        //$posts = Post::where('title', 'title3')->get();
        //$posts = Post::where('id', '>', '2')->get();
        //$posts = Post::inRandomorder()->limit(3)->get();
        $comments = Comment::orderBy('id', 'desc')->get();

        // $category = Category::find(1);
        // $comments = Comment::where('category_id', $category->id)->get();

        // $comments = $category->comments;
        //  dd($comments);

        // $comment = Comment::find(1);
        //  dd($comment->category);

        return view('comments.index')->with('comments', $comments);
    }

    //autocreate
    public function autocreate(){

        for ($i=0; $i < 10; $i++) { 
            
            $comment = new Comment();
            $comment->title = 'title ' . $i;
            $comment->content = 'content ' . $i;
            $comment->image = 'image ' . $i;
            $comment->likes = $i * 10;
            $comment->is_publisher = $i % 2;
            $comment->save();
        }

        return redirect()->route('home');
    }

    public function delete($id)
    {
        $post = Comment::findOrFail($id);
        $post->delete();
        return redirect()->route('comments');
    }

    public function restore($id)
    {
        $post = Comment::withTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('comments');
    }

    public function firstOrCreate()
    {
        Comment::firstOrCreate([
            'title' => 'some post'
            ],[
            'content' => 'some content',
            'image' => 'some image',
            'likes' => 123,
            'is_publisher' => 1,
        ]);

        return redirect()->route('comments');
    }

    
    public function updateOrCreate()
    {
        $comment = Comment::updateOrCreate([
            'title' => 'some post'
            ],[
            'content' => 'some content updated',
            'image' => 'some image updated',
            'likes' => 22,
            'is_publisher' => 0,
        ]);

        return redirect()->route('comments');
    }
    
}
