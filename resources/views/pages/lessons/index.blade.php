@extends('layout.app')
@section('content')
    <div class="themes container">
        <h3>Темы курса "{{ $course->name }}"</h3>
        <div class="admin_content">
            <table>
                <tr>
                    <th>№</th>
                    <th>Название темы</th>
                    <th class="last_th"><a href="{{ route('lessons.create', $course->id) }}" class="btn">Добавить</a></th>
                </tr>
                @forelse ($lessons as $lesson)
                    <tr class="order">
                        <td>{{ $lesson->order }}</td>
                        <td>{{ $lesson->name }}</td>
                        <td class="btn_td">
                            <!-- Кнопка "Вверх" -->
                            <form action="{{ route('lessons.move-up', $lesson) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="btn active" type="submit"
                                    {{ $lesson->order === 1 ? 'disabled' : '' }}>↑</button>
                            </form>
                            <!-- Кнопка "Вниз" -->
                            <form action="{{ route('lessons.move-down', $lesson) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="btn active" type="submit"
                                    {{ $lesson->order === $course->lessons()->count() ? 'disabled' : '' }}>↓</button>
                            </form>
                            <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn active"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="{{ route('lessons.delete', $lesson->id) }}" class="btn active"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr class="order">
                        <td colspan="3">Нет тем</td>
                    </tr>
                @endforelse
            </table>
            <a href="{{ route('admin') }}" class="btn">Вернуться к курсам</a>
        </div>
    </div>
@endsection
