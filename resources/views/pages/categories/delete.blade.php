@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Удаление категории</h3>
            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="form">
                @csrf
                @method('DELETE')
                <p>Вы уверены что хотите удалить категорию "<span>{{ $category->name }}</span>" ?</p>
                <div class="btns">
                    <a class="btn active" href="{{ route('categories.index') }}">Нет</a>
                    <input type="submit" class="btn" value="Да">
                </div>
            </form>
        </div>
    </div>
@endsection
