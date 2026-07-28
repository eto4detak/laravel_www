@extends('layouts.admin')

@section('content')
    <div>
        <a class="btn btn-success" href="{{ route('posts.one.create')}}">Add post</a>
        <div class="posts">
            @foreach ($posts as $el)
                <div class="post">
                    
                    <h2><a href="{{ route('posts.one', $el->id) }}">{{$el->id}}. {{ $el->title }}</a></h2>

                </div>
            @endforeach

            <div class="mt-3">{{ $posts->withQueryString()->links() }}</div>
        </div>
    </div>

@endsection