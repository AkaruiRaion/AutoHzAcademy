@extends('layout.app')
@section('content')
    <div class="banner container">
        <div class="banner__text">
            <div class="banner__title">
                <h1>Открой новые горизонты в мире автозвука!</h1>
                <p>Погрузись в мир качественного автозвука вместе с нашими курсами! Получи знания от лучших
                    специалистов и создай уникальное звуковое пространство в своем автомобиле!</p>
            </div>
            <a href="{{ route('courses_index') }}" class="btn">Начать обучение</a>
        </div>
        <img src="{{ asset('assets/img/banner_sub.png') }}" alt="sub">
    </div>

    <div class="home__about">
        <div class="home__about__title">
            <h2>Коротко о нас</h2>
            <div class="sub__title">
                <p>И</p>
                <p>Н</p>
                <p>Ф</p>
                <p>О</p>
            </div>
        </div>
        <div class="home__about__content container">
            <div class="main__info">
                <img src="{{ asset('assets/img/info_img.avif') }}" alt="info_img">
                <p>АвтоHz Академия - это уникальный образовательный проект, созданный профессионалами автозвука для всех,
                    кто хочет освоить это искусство.
                    <br><br>
                    Мы предлагаем бесплатные курсы, которые помогут вам разобраться во всех аспектах установки и настройки
                    автозвука - от базовых принципов до профессиональных техник.
                    <br><br>
                    Наша миссия - сделать знания о качественном автозвуке доступными каждому.
                </p>
            </div>
        </div>
    </div>

    <div class="actual">
        <div class="home__about__title">
            <h2>Актуальные курсы</h2>
            <div class="sub__title">
                <p>Т</p>
                <p>О</p>
                <p>П</p>
            </div>
        </div>
        <div class="actual_content container">
            <div class="slider">
                <div class="slider-track">
                    <div class="actual_cards">
                        @forelse ($courses as $course)
                            <div class="card">
                                <img src="{{ asset('storage/' . $course->image) }}" alt="actual_card">
                                <div class="card_content">
                                    <div class="card_text">
                                        <p>{{ $course->category->name }}</p>
                                        <h3>{{ $course->name }}</h3>
                                    </div>
                                    <div class="card_about">
                                        <div class="card_item">
                                            <i class="fa-solid fa-star"></i>
                                            <p>{{ number_format($course->getRating(), 1, '.', '') }}</p>
                                        </div>
                                        <div class="card_item">
                                            <i class="fa-solid fa-book"></i>
                                            <p>{{ $course->getLessonsCount() }}</p>
                                        </div>
                                        <div class="card_item">
                                            <i class="fa-solid fa-users"></i>
                                            <p>{{ $course->getUsersCount() }}</p>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('courses_show', $course->id) }}" class="btn active">Подробнее...</a>
                            </div>
                        @empty
                            <p>Курсов нет</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="slider_nav">
                <div class="slider__arrow arrow-prev">
                    <img src="{{ asset('assets/img/arrow_prev.svg') }}" alt="prev">
                </div>
                <div class="dots"></div>
                <div class="slider__arrow arrow-next">
                    <img src="{{ asset('assets/img/arrow_next.svg') }}" alt="next">
                </div>
            </div>
        </div>
    </div>

    <div class="action container" id="action">
        <div class="action__content">
            <div class="action__text">
                <h2>Стань частью нашей команды</h2>
                <p>Подай заявку, чтобы получить возможность стать преподавателем или модератором нашего сообщества и
                    участвовать в активном развитии нашего проекта.</p>
            </div>
            <form action="{{ route('role.order') }}#action" method="post" class="form">
                @csrf
                <div class="form_block">
                    <div class="form_lab">
                        <input type="text" name="email" class="inputs" placeholder="E-mail">
                        @error('email')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form_lab">
                        <select name="role" id="role">
                            <option value="">Кем хотите стать?</option>
                            <option value="teacher">Преподаватель</option>
                            <option value="moderator">Модератор</option>
                        </select>
                        @error('role')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <textarea name="comment" placeholder="Напишите о своем опыте"></textarea>
                @error('comment')
                    <p class="error">{{ $message }}</p>
                @enderror
                <input type="submit" value="Отправить заявку" name="reg" class="btn">
            </form>
        </div>
    </div>

    <div class="news">
        <div class="home__about__title">
            <h2>Последние новости</h2>
            <div class="sub__title">
                <p>N</p>
                <p>E</p>
                <p>W</p>
                <p>S</p>
            </div>
        </div>
        <div class="news_content container">
            <div class="news_cards">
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
            <a href="{{ route('posts.index') }}" class="btn">Все новости</a>
        </div>
    </div>
@endsection
