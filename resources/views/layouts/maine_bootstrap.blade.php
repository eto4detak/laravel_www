<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('header-title')</title>

    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <header>
        <div class="container">
            <div class="row">
                <span class="logo">Logo App</span>
                <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">О нас</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Контакты</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('posts') }}">Посты</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('comments') }}">Комментарии</a>
                        </li>
                        @can('view', auth()->user())
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.post.index') }}">Admin</a>
                        </li>
                        @endcan
                    </ul>
                    </div>
                </div>
                </nav>
            </div>
        </div>

    </header>
    <div class="container">
       @yield('content')
    </div>
    <footer>

    </footer>
</body>
</html>