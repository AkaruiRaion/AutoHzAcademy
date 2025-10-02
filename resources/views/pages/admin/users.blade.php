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
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn active">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn active">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'teacher')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                @endif
            </div>
            <form action="{{ route('admin.users') }}" method="get" class="filter">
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
                        <th>ФИО</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                        <th>Статус</th>
                        <th class="last_th"></th>
                    </tr>
                    @forelse ($users as $user)
                        <tr class="order">
                            <td>{{ $user->fio }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ date_format($user->created_at, 'd.m.Y') }}</td>
                            <td>{{ $user->status }}</td>
                            <td class="btn_td">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn active"><i
                                        class="fa-solid fa-pen"></i></a>
                                <a href="{{ route('admin.users.delete', $user->id) }}" class="btn active"><i
                                        class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td colspan="5">Ничего не найдено</td>
                        </tr>
                    @endforelse
                </table>
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
