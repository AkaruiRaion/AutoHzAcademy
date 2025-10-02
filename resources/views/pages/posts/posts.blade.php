@extends('layout.app')
@section('content')
    <div class="admin_page container">
        <h2>Панель администратора</h2>
        <div class="admin">
            <div class="admin_nav">
                @if (auth()->user()->role == 'admin')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn active">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn active">Новости</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                @elseif (auth()->user()->role == 'teacher')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                @endif
            </div>
            <form action="{{ route('admin.posts') }}" method="get" class="filter">
                @csrf
                <div class="form_lab">
                    <label for="search">Поиск</label>
                    <input type="text" name="search" class="inputs" placeholder="Введите текст"
                        value="{{ request('search') }}">
                </div>
                <input type="submit" class="btn" value="Поиск">
            </form>
            <div class="admin_content">
                <table>
                    <tr>
                        <th>№</th>
                        <th>Заголовок</th>
                        <th>Дата</th>
                        <th class="last_th"><a href="{{ route('posts.create') }}" class="btn">Добавить новость</a></th>
                    </tr>
                    @forelse ($posts as $post)
                        <tr class="order">
                            <td>{{ $post->id }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ date_format($post->publish_date, 'd.m.Y') }}</td>
                            <td class="btn_td">
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn active"><i
                                        class="fa-solid fa-pen"></i></a>
                                <a href="{{ route('posts.delete', $post->id) }}" class="btn active"><i
                                        class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td colspan="4">Нет новостей</td>
                        </tr>
                    @endforelse
                </table>
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection
