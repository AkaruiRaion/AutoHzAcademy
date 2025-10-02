@extends('layout.app')
@section('content')
    <div class="catalog container">
        <div class="home__about__title">
            <h2>Мои курсы</h2>
            <div class="sub__title">
                <p>К</p>
                <p>У</p>
                <p>Р</p>
                <p>С</p>
                <p>Ы</p>
            </div>
        </div>
        <form action="{{ route('courses.mine') }}" method="get" class="filter">
            @csrf
            <div class="form_lab">
                <label for="search">Поиск</label>
                <input type="text" name="search" class="inputs" placeholder="Введите текст"
                    value="{{ request('search') }}">
            </div>
            <div class="form_lab">
                <label for="category_id">Категория</label>
                <select name="category_id" id="category_id">
                    <option value="">Все</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input type="submit" class="btn" value="Поиск">
        </form>
        <div class="catalog_content">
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
                    <a href="{{ route('courses.learn', $course->id) }}" class="btn active">Подробнее...</a>
                </div>
            @empty
                <p>Курсов нет</p>
            @endforelse
        </div>
        {{ $courses->links() }}
    </div>
@endsection
