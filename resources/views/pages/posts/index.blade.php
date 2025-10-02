@extends('layout.app')
@section('content')
    <div class="news_page">
        <div class="home__about__title">
            <h2>Новости из мира автозвука</h2>
            <div class="sub__title">
                <p>N</p>
                <p>E</p>
                <p>W</p>
                <p>S</p>
            </div>
        </div>
        <div class="news_content container">
            <div class="post_cards">
                @forelse ($posts as $post)
                    <div class="news_card">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="actual_card">
                        <div class="news_text">
                            <h3>{{ $post->title }}</h3>
                            <p>{{ $post->subtitle }}</p>
                            <p class="date">{{ date_format($post->publish_date, 'd.m.Y') }}</p>
                        </div>
                        <a href="{{ route('posts_show', $post->id) }}" class="btn active">Подробнее...</a>
                    </div>
                @empty
                    <p>Новостей пока нет</p>
                @endforelse
            </div>
        </div>
        {{ $posts->links() }}
    </div>
@endsection
