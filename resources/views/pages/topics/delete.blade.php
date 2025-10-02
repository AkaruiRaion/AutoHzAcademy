@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Удаление раздела</h3>
            <form action="{{ route('topics.destroy', $topic->id) }}" method="POST" class="form">
                @csrf
                @method('DELETE')
                <p>Вы уверены что хотите удалить раздел "<span>{{ $topic->name }}</span>" ?</p>
                <div class="btns">
                    <a class="btn active" href="{{ route('topics.index') }}">Нет</a>
                    <input type="submit" class="btn" value="Да">
                </div>
            </form>
        </div>
    </div>
@endsection
