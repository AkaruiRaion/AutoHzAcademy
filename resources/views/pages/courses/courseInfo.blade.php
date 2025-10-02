@extends('layout.app')
@section('content')
    <div class="course_info container">
        <div class="course_info_content">
            <div class="course_info_main">
                <div class="course_info_about">
                    <h3>Описание данного курса:</h3>
                    <p> О курсе: <br><br>
                        {{ $course->about1 }} <br><br> Вы узнаете:<br><br>
                        {{ $course->about2 }} <br><br>Кому подойдет этот курс:<br><br>
                        {{ $course->about3 }}</p>
                </div>
                <div class="course_info_themes">
                    <h3>Программа курса</h3>
                    <div class="accordeon" id="accordeon">
                        @forelse ($course->lessons as $lesson)
                            <div class="accordeon__item">
                                <h3>{{ $lesson->order }}. {{ $lesson->name }}</h3>
                                <p>{{ $lesson->description }}</p>
                            </div>
                        @empty
                            <p>Темы отсутствуют</p>
                        @endforelse
                    </div>
                </div>
                <div class="course_rating">
                    <h3>Отзывы пользователей</h3>
                    <div class="rating_cards">
                        @forelse ($ratings as $rating)
                            <div class="rating_card">
                                <div class="rating_content">
                                    <h4>Рейтинг:</h4>
                                    <div class="card_item">
                                        <i class="fa-solid fa-star"></i>
                                        <p>{{ number_format($rating->rating, 1, '.', '') }}</p>
                                    </div>
                                </div>
                                <div class="rating_comment">
                                    <p>{{ $rating->comment }}</p>
                                </div>
                                <div class="rating_bottom">
                                    <div class="author">
                                        <img src="{{ asset('' . $rating->user->image) }}" alt="">
                                        <p>{{ $rating->user->fio }}</p>
                                    </div>
                                    <div class="likes">
                                        <div class="lik">
                                            <i class="fa-solid fa-thumbs-up"></i>
                                            <p>12</p>
                                        </div>
                                        <div class="dislik">
                                            <i class="fa-solid fa-thumbs-down"></i>
                                            <p>2</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>Отзывов нет</p>
                        @endforelse
                    </div>
                    {{-- {{ $ratings->links() }} --}}
                </div>
            </div>
            <div class="course_info_side">
                <h3>{{ $course->name }}</h3>
                <div class="side_text">
                    <div class="side_item">
                        <p>Категория:</p>
                        <p>{{ $course->category->name }}</p>
                    </div>
                    <div class="side_item">
                        <p>Рейтинг курса:</p>
                        <div class="card_item">
                            <i class="fa-solid fa-star"></i>
                            <p>{{ number_format($course->getRating(), 1, '.', '') }}</p>
                        </div>
                    </div>
                    <div class="side_item">
                        <p>Кол-во уроков:</p>
                        <div class="card_item">
                            <i class="fa-solid fa-book"></i>
                            <p>{{ $course->getLessonsCount() }}</p>
                        </div>
                    </div>
                    <div class="side_item">
                        <p>Кол-во учащихся:</p>
                        <div class="card_item">
                            <i class="fa-solid fa-users"></i>
                            <p>{{ $course->getUsersCount() }}</p>
                        </div>
                    </div>
                    <div class="side_item">
                        <p>Автор:</p>
                        <div class="author">
                            <img src="{{ asset('' . $course->user->image) }}" alt="">
                            <p>{{ $course->user->fio }}</p>
                        </div>
                    </div>
                    <div class="side_item">
                        <p>Обновлено:</p>
                        <p>{{ date_format($course->updated_at, 'd.m.Y') }}</p>
                    </div>
                </div>
                @if (auth()->check())
                    @if (auth()->user()->hasCourse($course->id))
                        <a href="{{ route('courses.learn', $course->id) }}" class="btn">Продолжить изучение</a>
                    @else
                        <form action="{{ route('order.create', $course->id) }}" method="post">
                            @csrf
                            <input type="submit" class="btn" value="Записаться на курс">
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn">Записаться на курс</a>
                @endif
            </div>
        </div>

    </div>
@endsection
