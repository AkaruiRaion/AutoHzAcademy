@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Изменение категории</h3>
            <form action="{{ route('categories.update', $category->id) }}" method="POST" class="form">
                @csrf
                @method('PUT')
                <div class="form_lab">
                    <label for="name">Название</label>
                    <input type="text" class="inputs" name="name" placeholder="Название" value="{{ $category->name }}">
                </div>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="form_btns">
                    <a href="{{ route('categories.index') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
