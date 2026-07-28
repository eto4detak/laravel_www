@extends('layouts.maine_bootstrap')

@section('header-title')
Создать пост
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

<div class="conteiner">
    <div class="row">
        <h1>Создать пост</h1>

       <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="">
                @error('title')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="anons" class="form-label">anons</label>
                <input type="text" class="form-control" id="anons" name="anons" value="">
                @error('anons')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="text" class="form-label">text</label>
                <textarea type="text" class="form-control" id="text" name="text" ></textarea>
                @error('text')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
             <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option 
                        {{old('category_id') == $category->id ? ' selected' : ''}}
                        value="{{ $category->id }}" >{{ $category->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="tags" class="form-label">Tags</label>
                <select multiple id="tags" name="tags[]" class="form-select">
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" >{{ $tag->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>

    @include('includes.aside')
</div>
@endsection
