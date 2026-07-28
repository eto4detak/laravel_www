<?php 

namespace App\Services\Post;

use App\Models\Post;
use App\Models\PostTag;

class Service
{
    public function store($data)
    {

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
    }

    public function update($id, $data)
    {
        $post = Post::findOrFail($id);
        $post->title = $data['title'];
        $post->anons =  $data['anons'];
        $post->text =  $data['text'];
        $post->category_id =  $data['category_id'];
        $post->save();

        //связь многие ко многим посты и тэги. заменяет тэги на новые
        $post->tags()->sync($data['tags']);
    }
}


