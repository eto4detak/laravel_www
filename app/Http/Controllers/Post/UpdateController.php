<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    public function __invoke($id, Request $request)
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
 
}
