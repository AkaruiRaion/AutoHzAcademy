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
                    <a href="{{ route('admin.ratings') }}" class="btn active">Отзывы</a>
                    <a href="{{ route('admin.workers') }}" class="btn">Работники</a>
                @elseif (auth()->user()->role == 'moderator')
                    <a href="{{ route('topics.index') }}" class="btn">Разделы</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                    <a href="{{ route('admin.posts') }}" class="btn">Новости</a>
                    <a href="{{ route('admin.ratings') }}" class="btn active">Отзывы</a>
                @elseif (auth()->user()->role == 'teacher')
                    <a href="{{ route('admin') }}" class="btn active">Курсы</a>
                    <a href="{{ route('categories.index') }}" class="btn">Категории</a>
                    <a href="{{ route('orders.index') }}" class="btn">Заявки</a>
                @endif
            </div>
            <div class="admin_content">
                <table>
                    <tr>
                        <th>Оценка</th>
                        <th>Название курса</th>
                        <th>Автор</th>
                        <th>Комментарий</th>
                        <th class="last_th"></th>
                    </tr>
                    @forelse ($ratings as $rating)
                        <tr class="order">
                            <td>
                                <div class="card_item">
                                    <i class="fa-solid fa-star" style="color: yellow"></i>
                                    <p>{{ $rating->rating }}</p>
                                </div>
                            </td>
                            <td>{{ $rating->course->name }}</td>
                            <td>{{ $rating->user->fio }}</td>
                            <td>{{ $rating->comment }}</td>
                            <td>
                                <div class="btn_td">
                                    @if ($rating->status == 'новый')
                                        <form action="{{ route('rating.up', $rating->id) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn active"><i
                                                    class="fa-solid fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('rating.down', $rating->id) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn active"><i
                                                    class="fa-solid fa-close"></i></button>
                                        </form>
                                    @elseif ($rating->status == 'одобрен')
                                        <p>Одобрен</p>
                                    @elseif ($rating->status == 'отклонен')
                                        <p>Отклонен</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="order">
                            <td colspan="5">Нет отзывов</td>
                        </tr>
                    @endforelse
                </table>
                {{ $ratings->links() }}
            </div>
        </div>
    </div>
@endsection
