<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Filters\PostFilter;
use App\Http\Requests\Post\FilterRequest;
use App\Models\Post;

class IndexController extends BaseController
{
    public function __invoke(FilterRequest $request)
    {
        $data = $request->validated();

        //$posts = Post::where('category_id', 5)->get();
        // $posts = Post::orderBy('id', 'desc')->get();
       //$posts = Post::paginate(10);


        // $query = Post::query();
        // if(isset($data['category_id'])){
        //     $query->where('category_id', $data['category_id']);
        // }
        // if(isset($data['title'])){
        //     $query->where('title','like', "%{$data['title']}%");
        // }
        //  if(isset($data['content'])){
        //     $query->where('content','like', "%{$data['content']}%");
        // }
        // $posts = $query->get();
        

        $filter = app()->make(PostFilter::class, ['queryParams' => array_filter($data)]);
        $posts = Post::filter($filter)->paginate(10);
       // dd($posts);
        return view('posts.index')->with('posts', $posts);
    }
    
 
}
