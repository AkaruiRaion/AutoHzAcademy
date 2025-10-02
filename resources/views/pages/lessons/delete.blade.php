@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Удаление темы</h3>
            <form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST" class="form">
                @csrf
                @method('DELETE')
                <p>Вы уверены что хотите удалить тему "<span>{{ $lesson->name }}</span>" из курса
                    "<span>{{ $lesson->course->name }}</span>" ?</p>
                <div class="btns">
                    <a class="btn active" href="{{ route('lessons.index', $lesson->course->id) }}">Нет</a>
                    <input type="submit" class="btn" value="Да">
                </div>
            </form>
        </div>
    </div>
@endsection
