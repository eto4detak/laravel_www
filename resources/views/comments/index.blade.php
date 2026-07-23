@extends('layouts.maine')

@section('header-title')
Все комменты сайта
@endsection

@section('content')
<div class="main-conteiner">
    <div class="main-block">
        <h1>Все комментарии сайта</h1>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum repudiandae expedita, assumenda in molestiae, rem, pariatur iste quasi itaque eos reprehenderit? Eligendi dicta illum quibusdam nemo, fugiat voluptas asperiores expedita.</p>

    </div>

    @include('includes.aside')
</div>
<div class="posts">
    @foreach ($comments as $el)
        <div class="post">
            <h2>{{ $el->title }}</h2>
            <p>{{ $el->content }}</p>
        </div>
    @endforeach
</div>
@endsection
