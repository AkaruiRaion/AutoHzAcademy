@extends('layout.app')
@section('content')
    <div class="admin_page container">
        <h2>Панель администратора</h2>
        <div class="admin">
            <div class="admin_nav">
                @if (auth()->user()->role == 'admin')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('topics.index') }}" class="btn active">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn active">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                @elseif (auth()->user()->role == 'teacher')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                @endif
            </div>
            <div class="admin_content">
                <table>
                    <tr>
                        <th>№</th>
                        <th>Название раздела</th>
                        <th class="last_th"><a href="{{ route('topics.create') }}" class="btn">Добавить раздел</a>
                        </th>
                    </tr>
                    @forelse ($topics as $topic)
                        <tr class="order">
                            <td>{{ $topic->id }}</td>
                            <td>{{ $topic->name }}</td>
                            <td class="btn_td">
                                <a href="{{ route('topics.edit', $topic->id) }}" class="btn active"><i
                                        class="fa-solid fa-pen"></i></a>
                                <a href="{{ route('topics.delete', $topic->id) }}" class="btn active"><i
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
                {{ $topics->links() }}
            </div>
        </div>
    </div>
@endsection
