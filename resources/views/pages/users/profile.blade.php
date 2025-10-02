@extends('layout.app')
@section('content')
    <div class="profile container">
        <div class="profile_info">
            <img src="{{ asset('' . auth()->user()->image) }}" alt="profile">
            <div class="profile_content">
                <h3>{{ auth()->user()->fio }}</h3>
                <div class="profile_text">
                    <p>Почта: {{ auth()->user()->email }}</p>
                </div>
                <div class="btns">
                    @if (auth()->user()->role == 'admin')
                        <a href="{{ route('admin') }}" class="btn">Админ панель</a>
                    @elseif (auth()->user()->role == 'moderator')
                        <a href="{{ route('topics.index') }}" class="btn">Админ панель</a>
                    @elseif (auth()->user()->role == 'teacher')
                        <a href="{{ route('admin') }}" class="btn">Админ панель</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="btn">Редактировать</a>
                    <form action="{{ route('exit') }}" method="post">
                        @csrf
                        <input type="submit" value="Выход" class="btn active">
                    </form>
                </div>
            </div>
        </div>

        <div class="orders">
            <h3>Заявки на курсы</h3>
            <div class="orders_list">
                <table>
                    <tr>
                        <th>Название курса</th>
                        <th>Дата заявки</th>
                        <th>Статус</th>
                        <th>Дополнительно</th>
                        <th class="last_th"></th>
                    </tr>
                    @forelse ($orders as $order)
                        <tr class="order">
                            <td>{{ $order->course->name }}</td>
                            <td>{{ date_format($order->created_at, 'd.m.Y') }}</td>
                            <td>{{ $order->status }}</td>
                            <td>{{ $order->status == 'отклонен' ? $order->reason : '' }}</td>
                            <td>
                                <div class="btn_td">
                                    @if ($order->status == 'одобрен')
                                        @if ($order->course->isRating())
                                            <a href="{{ route('raiting.create', $order->course->id) }}"
                                                class="btn active">Оценить</a>
                                        @endif
                                        <a href="{{ route('courses.learn', $order->course->id) }}"
                                            class="btn active">Перейти</a>
                                    @else
                                        <a href="{{ route('courses.mine') }}" class="btn active">Мои курсы</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Заявки не найдены</td>
                        </tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
@endsection
