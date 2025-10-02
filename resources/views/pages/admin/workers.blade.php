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
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn active">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.users') }}" class="btn">Пользователи</a>
                    <a href="{{ route('admin.ratings') }}" class="btn">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn active">Работники</a>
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
                        <th>E-mail</th>
                        <th>Желаемая роль</th>
                        <th>Дата заявки</th>
                        <th>Комментарий</th>
                    </tr>
                    @forelse ($orders as $order)
                        <tr class="order">
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->role }}</td>
                            <td>{{ date_format($order->created_at, 'd.m.Y') }}</td>
                            <td>{{ $order->comment }}</td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td colspan="5">Нет заявок</td>
                        </tr>
                    @endforelse
                </table>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection
