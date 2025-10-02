@extends('layout.app')
@section('content')
    <div class="forum container">
        <div class="question">
            <div class="question_item">
                <div class="question_text">
                    <p>{{ $question->topic->name }}</p>
                    <h3>{{ $question->title }}</h3>
                </div>
                <div class="question_about">
                    <div class="author">
                        <img src="{{ asset('' . $question->user->image) }}" alt="">
                        <p>{{ $question->user->fio }}</p>
                    </div>
                    <p class="date">{{ date_format($question->created_at, 'd.m.Y') }}</p>
                </div>
            </div>
            <div class="question_content">
                <h3>Содержание:</h3>
                <div class="content">
                    @if ($question->image)
                        <img src="{{ asset('storage/' . $question->image) }}" alt="">
                    @endif
                    {!! $question->content !!}
                </div>
            </div>
        </div>
        <div class="answers" id="answers">
            <div class="answers_title">
                <h3>Ответы:</h3>
                <a href="{{ route('answer.create', $question->id) }}" class="btn">Ответить</a>
            </div>
            <div class="forum_content">
                @forelse ($answers as $answer)
                    <div class="answer">
                        <div class="answer_title">
                            <div class="author">
                                <p>От:</p>
                                <img src="{{ asset('' . $answer->user->image) }}" alt="">
                                <p>{{ $answer->user->fio }}</p>
                            </div>
                            <p class="date">{{ date_format($answer->created_at, 'd.m.Y') }}</p>
                        </div>
                        <div class="content">
                            @if ($answer->image)
                                <img src="{{ asset('storage/' . $answer->image) }}" alt="">
                            @endif
                            {!! $answer->content !!}
                        </div>
                    </div>
                @empty
                    <p>Ответов пока нет</p>
                @endforelse
            </div>
            {{ $answers->links() }}
        </div>



    </div>
@endsection
