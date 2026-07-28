<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StoreRequest;
use App\Models\Post;
use App\Models\PostTag;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request)
    {
       $data = $request->validated();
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
 
}
