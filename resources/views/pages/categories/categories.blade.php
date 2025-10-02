@extends('layout.app')
@section('content')
    <div class="admin_page container">
        <h2>Панель администратора</h2>
        <div class="admin">
            <div class="admin_nav">
                @if (auth()->user()->role == 'admin')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn active">Категории</a>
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
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn active">Категории</a>
                @endif
            </div>
            <div class="admin_content">
                <table>
                    <tr>
                        <th>№</th>
                        <th>Название категории</th>
                        <th class="last_th"><a href="{{ route('categories.create') }}" class="btn">Добавить категорию</a>
                        </th>
                    </tr>
                    @forelse ($categories as $category)
                        <tr class="order">
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td class="btn_td">
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn active"><i
                                        class="fa-solid fa-pen"></i></a>
                                <a href="{{ route('categories.delete', $category->id) }}" class="btn active"><i
                                        class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td>Ничего не найдено</td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforelse
                </table>
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
