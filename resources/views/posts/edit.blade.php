@extends('layouts.maine')

@section('header-title')
Редактировать пост
@endsection

@section('content')
@if($errors->any())
    <div class="block-error">
        <ul>
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="main-conteiner">
    <div class="main-block">
        <h1>Редактировать пост</h1>

        <form action="{{ route('posts.edit', $post->id) }}" method="POST">
            @csrf

            <label for="name">Введите название</label>
            <input type="text" placeholder="Введите название" name="title" id="title" value="{{ $post->title }}">

            <label for="anons">Введите анонс</label>
            <input type="text" placeholder="Введите анонс" name="anons" id="anons" value="{{ $post->anons }}">

            <label for="text">Введите текст</label>
            <textarea  placeholder="Введите текст" name="text" id="text">{{ $post->text }}</textarea>
        
            <button type="submit">Редактировать</button>
        </form>
    </div>

    @include('includes.aside')
</div>
@endsection
