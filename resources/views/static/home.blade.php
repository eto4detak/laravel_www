@extends('layouts.maine_bootstrap')

@section('header-title')
Главная страница
@endsection

@section('content')
<div class="main-conteiner">
    <div class="main-block">
        <h1>Home Page</h1>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum repudiandae expedita, assumenda in molestiae, rem, pariatur iste quasi itaque eos reprehenderit? Eligendi dicta illum quibusdam nemo, fugiat voluptas asperiores expedita.</p>

    </div>

    @include('includes.aside')
</div>
@endsection