@extends('layout.app')
@section('content')
    <div class="admin_page container">
        <h2>Панель администратора</h2>
        <div class="admin">
            <div class="admin_nav">
                @if (auth()->user()->role == 'admin')
                    <a href="{{ route('admin') }}" class="btn active">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'teacher')
                    <a href="{{ route('admin') }}" class="btn active">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                @endif
            </div>
            <form action="{{ route('admin') }}" method="get" class="filter">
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
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <input type="submit" class="btn" value="Поиск">
            </form>
            <div class="admin_content">
                <table>
                    <tr>
                        <th>№</th>
                        <th>Название курса</th>
                        <th>Автор</th>
                        <th>Дата изменения</th>
                        <th class="last_th"><a href="{{ route('courses.create') }}" class="btn">Добавить курс</a></th>
                    </tr>
                    @forelse ($courses as $course)
                        <tr class="order">
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->user->fio }}</td>
                            <td>{{ date_format($course->updated_at, 'd.m.Y') }}</td>
                            <td class="btn_td">
                                <a href="{{ route('lessons.index', $course->id) }}" class="btn active"
                                    title="Настройка уроков"><i class="fa-solid fa-gear"></i></a>
                                <a href="{{ route('courses.edit', $course->id) }}" class="btn active"><i
                                        class="fa-solid fa-pen"></i></a>
                                <a href="{{ route('courses.delete', $course->id) }}" class="btn active"><i
                                        class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td colspan="5">Нет курсов</td>
                        </tr>
                    @endforelse
                </table>
                {{ $courses->links() }}
            </div>
        </div>
    </div>
@endsection
