@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Удаление курса</h3>
            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="form">
                @csrf
                @method('DELETE')
                <p>Вы уверены что хотите удалить курс "<span>{{ $course->name }}</span>" ?</p>
                <div class="btns">
                    <a class="btn active" href="{{ route('admin') }}">Нет</a>
                    <input type="submit" class="btn" value="Да">
                </div>
            </form>
        </div>
    </div>
@endsection
