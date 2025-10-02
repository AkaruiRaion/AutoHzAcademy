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
                    <a href="{{ route('orders.index') }}" class="btn active">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn active">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                @elseif (auth()->user()->role == 'teacher')
                    <a href="{{ route('admin') }}" class="btn">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('orders.index') }}" class="btn active">Заявки</a>
                @endif
            </div>
            <form action="{{ route('orders.index') }}" method="get" class="filter">
                @csrf
                <div class="form_lab">
                    <label for="status">Статус</label>
                    <select name="status" id="status">
                        <option value="">Все</option>
                        <option value="новый" {{ request('status') == 'новый' ? 'selected' : '' }}>Новый</option>
                        <option value="одобрен" {{ request('status') == 'одобрен' ? 'selected' : '' }}>Одобрен</option>
                        <option value="отклонен" {{ request('status') == 'отклонен' ? 'selected' : '' }}>Отклонен</option>
                    </select>
                </div>
                <input type="submit" class="btn" value="Поиск">
            </form>
            <div class="admin_content">
                <table>
                    <tr>
                        <th>№</th>
                        <th>Название курса</th>
                        <th>Пользователь</th>
                        <th>Дата заявки</th>
                        <th>Статус</th>
                        <th class="last_th"></th>
                    </tr>
                    @forelse ($orders as $order)
                        <tr class="order">
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->course->name }}</td>
                            <td>{{ $order->user->fio }}</td>
                            <td>{{ date_format($order->course->created_at, 'd.m.Y') }}</td>
                            <td>{{ $order->status }}</td>
                            <td class="btn_td">
                                <a href="{{ route('orders.edit', $order->id) }}" class="btn active"><i
                                        class="fa-solid fa-pen"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td colspan="6">Нет заявок</td>
                        </tr>
                    @endforelse
                </table>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection
