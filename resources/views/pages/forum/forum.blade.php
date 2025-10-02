@extends('layout.app')
@section('content')
    <div class="forum container">
        <div class="home__about__title">
            <h2>Список обсуждений</h2>
            <div class="sub__title">
                <p>Ф</p>
                <p>О</p>
                <p>Р</p>
                <p>У</p>
                <p>М</p>
            </div>
        </div>
        <div class="forum_dop_content">
            <form action="{{ route('forum.index') }}" method="get" class="filter">
                @csrf
                <div class="form_lab">
                    <label for="search">Поиск</label>
                    <input type="text" name="search" class="inputs" placeholder="Введите текст"
                        value="{{ request('search') }}">
                </div>
                <div class="form_lab">
                    <label for="topic_id">Категория</label>
                    <select name="topic_id" id="">
                        <option value="">Все</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}" {{ request('topic_id') == $topic->id ? 'selected' : '' }}>
                                {{ $topic->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <input type="submit" class="btn" value="Поиск">
            </form>
            @auth
                <a href="{{ route('forum.create') }}" class="btn">Создать обсуждение</a>
            @endauth
        </div>

        <div class="forum_content">
            @forelse ($questions as $question)
                <div class="forum_item">
                    <div class="forum_text">
                        <p>{{ $question->topic->name }}</p>
                        <h3>{{ $question->title }}</h3>
                        <p class="date">{{ date_format($question->created_at, 'd.m.Y') }}</p>
                    </div>
                    <div class="forum_about">
                        <p>Ответы: <span>{{ count($question->answers) }}</span></p>
                        <div class="author">
                            <p>Автор:</p>
                            <img src="{{ asset('' . $question->user->image) }}" alt="">
                            <p>{{ $question->user->fio }}</p>
                        </div>
                        <a href="{{ route('forum.show', $question->id) }}" class="btn">Открыть</a>
                    </div>
                </div>
            @empty
                <p>Обсуждений пока нет</p>
            @endforelse
        </div>
        {{ $questions->links() }}
    </div>
@endsection
