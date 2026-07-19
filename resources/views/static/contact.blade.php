@extends('layouts.maine')

@section('header-title')
Контакты страница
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
        <h1>Contact Page</h1>

        <form action="{{ route('contact.post') }}" method="POST">
            @csrf

            <label for="name">Введите имя</label>
            <input type="text" placeholder="Введите имя" name="name" id="name" value="{{ old('name') }}">

            <label for="email">Введите email</label>
            <input type="text" placeholder="Введите email" name="email" id="email" value="{{ old('email') }}">

            <label for="subject">Тема сообщения</label>
            <input type="text" placeholder="Тема сообщения" name="subject" id="subject" value="{{ old('subject') }}">

            <label for="message">Введите сообщение</label>
            <textarea  placeholder="Введите сообщение" name="message" id="message">{{ old('message') }}</textarea>
        
            <button type="submit">Отправить сообщение </button>
        </form>
    </div>

    @include('includes.aside')
</div>
@endsection
