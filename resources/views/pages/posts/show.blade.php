@extends('layout.app')
@section('content')
    <div class="post_content container">
        <a href="{{ route('posts_index') }}" class="btn">Назад</a>
        <div class="post">
            <div class="post_title">
                <h2>{{ $post->title }}</h2>
                <p class="date">{{ date_format($post->publish_date, 'd.m.Y') }}</p>
            </div>
            <img src="{{ asset('storage/' . $post->image) }}" alt="Обложка" class="img-fluid">
            <div class="post_text">
                {!! $post->content !!}
            </div>
        </div>
    </div>
@endsection
