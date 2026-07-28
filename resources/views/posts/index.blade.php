@extends('layouts.maine_bootstrap')

@section('header-title')
Все посты сайта
@endsection

@section('content')
<div class="main-conteiner">
    <div class="main-block">
        <h1>Все посты сайта</h1>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum repudiandae expedita, assumenda in molestiae, rem, pariatur iste quasi itaque eos reprehenderit? Eligendi dicta illum quibusdam nemo, fugiat voluptas asperiores expedita.</p>

    </div>

    @include('includes.aside')
</div>
<a class="btn btn-success" href="{{ route('posts.one.create')}}">Add post</a>
<div class="posts">
    @foreach ($posts as $el)
        <div class="post">
            <h2>{{$el->id}}. {{ $el->title }}</h2>
            <p><a href="{{ route('posts.one', $el->id) }}">Детальнее</a></p>
        </div>
    @endforeach

    <div class="mt-3">{{ $posts->withQueryString()->links() }}</div>
</div>
@endsection
